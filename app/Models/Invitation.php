<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Invitation extends Model
{
    use HasFactory;

    protected $table = 'invitations';
    protected $fillable = [
        'user_id',
        'service_type',
        'managed_by',
        'theme_id',
        'slug',
        'title',
        'is_active',
        'is_paid',
        'published_at',
        'expired_at',
        'max_guests',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_paid' => 'boolean',
            'managed_by' => 'integer',
            'published_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    // Boot method for auto-generating slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invitation) {
            if (empty($invitation->slug)) {
                $invitation->slug = Str::slug($invitation->title ?? 'undangan') . '-' . Str::random(6);
            }
        });

        static::saving(function (Invitation $invitation) {
            if ($invitation->exists && $invitation->isDirty('user_id')) {
                $invitation->managed_by = null;
            }
            if ($invitation->isDirty('managed_by') && $invitation->managed_by !== null) {
                if (! $invitation->user()->where('role', 'customer')->exists() ||
                    ! $invitation->manager()->where('role', 'admin')->where('is_active', true)->exists()) {
                    throw new \InvalidArgumentException('Penugasan memerlukan pemilik pelanggan dan admin aktif.');
                }
            }
        });
    }

    public function scopeAccessibleTo($query, User $user)
    {
        if (! $user->isActive() || ! $user->exists) {
            return $query->whereRaw('1 = 0');
        }
        if ($user->isSuperAdmin()) {
            return $query;
        }

        // Keep ownership and assignment inside one group before callers add more filters.
        return $query->where(function ($q) use ($user) {
            $q->where('user_id', $user->id);
            if ($user->role === 'admin' && $this->getConnection()->getSchemaBuilder()->hasColumn('invitations', 'managed_by')) {
                $q->orWhere(fn ($assigned) => $assigned->where('managed_by', $user->id)
                    ->whereRelation('user', 'role', 'customer'));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function designPackage(): string
    {
        // Existing orders retain the rights of their previously assigned design.
        $default = $this->theme?->is_premium ? 'premium' : 'free';

        return $this->relationLoaded('settings')
            ? ($this->settings->firstWhere('key', 'design_package')?->value ?? $default)
            : Setting::getValue($this->id, 'design_package', $default);
    }

    public function allowsDesign(): bool
    {
        return $this->theme?->is_active && (! $this->theme->is_premium || $this->designPackage() === 'premium');
    }

    public function colorOptions(): array
    {
        return config('invitation-colors')[$this->theme?->slug] ?? [];
    }

    public function colorVariant(): ?string
    {
        $options = $this->colorOptions();
        if (! $options) {
            return null;
        }

        $choice = $this->settings->firstWhere('key', 'color_variant')?->value;
        if ($this->service_type === 'self_service' && $this->designPackage() !== 'premium') {
            return array_key_first($options);
        }

        return is_string($choice) && isset($options[$choice]) ? $choice : array_key_first($options);
    }

    public function canChooseColor(User $actor): bool
    {
        return $this->colorOptions() && $this->canEditContent($actor)
            && ($this->service_type === 'full_service'
                || ($this->service_type === 'self_service' && $this->designPackage() === 'premium'));
    }

    public function readyForAccess(): bool
    {
        return in_array($this->service_type, ['self_service', 'full_service'], true)
            && $this->user?->isCustomer() && $this->withinOrderLimits()
            && app(\App\View\InvitationTemplateResolver::class)->resolve($this->theme->slug) !== null;
    }

    public function withinOrderLimits(): bool
    {
        return $this->is_active && $this->is_paid && (! $this->expired_at || $this->expired_at->isFuture())
            && $this->max_guests > 0 && $this->guests()->count() <= $this->max_guests && $this->allowsDesign();
    }

    public function canEditContent(User $actor): bool
    {
        if (! $actor->isActive() || ! static::accessibleTo($actor)->whereKey($this)->exists()) {
            return false;
        }
        if ($this->service_type === null) {
            return $actor->isAdmin() && ! $this->user?->isCustomer();
        }

        return $this->user?->isCustomer() && $this->withinOrderLimits() && match ($this->service_type) {
            'self_service' => $actor->isCustomer() && $this->user_id === $actor->id,
            'full_service' => $actor->isAdmin(),
            default => false,
        };
    }

    public function returnToDraft(): void
    {
        $this->published_at = null;
        $this->settings()->where('key', 'publication_approval')->delete();
        Setting::setValue($this->id, 'content_revision', (string) Str::uuid());
    }

    public function revision(): string
    {
        return Setting::getValue($this->id, 'content_revision', 'initial');
    }

    public function hasOwnerApproval(): bool
    {
        $approval = Setting::getValue($this->id, 'publication_approval');
        return $this->user_id !== null && ($approval['owner'] ?? null) === $this->user_id
            && ($approval['revision'] ?? null) === $this->revision();
    }

    public function scopeVisibleToGuests($query)
    {
        // Legacy links must also work before the service migration is deployed.
        if (! $this->getConnection()->getSchemaBuilder()->hasColumn('invitations', 'service_type')) {
            return $query;
        }

        return $query->whereNull('service_type')->orWhere(fn ($order) => $order
            ->whereIn('service_type', ['self_service', 'full_service'])->active()->published()
            ->where('is_paid', true)->where(fn ($q) => $q->whereNull('expired_at')->orWhere('expired_at', '>', now())));
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'managed_by');
    }

    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }

    public function couple()
    {
        return $this->hasOne(Couple::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class)->orderBy('order');
    }

    public function stories()
    {
        return $this->hasMany(Story::class)->orderBy('order');
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class)->orderBy('order');
    }

    public function gifts()
    {
        return $this->hasMany(Gift::class)->orderBy('order');
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function rsvps()
    {
        return $this->hasMany(RSVP::class);
    }

    public function wishes()
    {
        return $this->hasMany(Wish::class);
    }

    protected function childRouteBindingRelationshipName($childType)
    {
        return $childType === 'music' ? 'musics' : parent::childRouteBindingRelationshipName($childType);
    }

    public function musics()
    {
        return $this->belongsToMany(Music::class, 'invitation_music')
                    ->withPivot('order', 'is_autoplay', 'volume', 'start_seconds')
                    ->orderBy('invitation_music.order');
    }

    public function settings()
    {
        return $this->hasMany(Setting::class);
    }

    public function visitorLogs()
    {
        return $this->hasMany(VisitorLog::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    // Helpers
    public function getTotalGuestsAttribute()
    {
        return $this->guests()->count();
    }

    public function getTotalRSVPAttendingAttribute()
    {
        return $this->rsvps()->where('attendance', 'hadir')->count();
    }

    public function getTotalWishesAttribute()
    {
        return $this->wishes()->count();
    }

    public function getUrlAttribute()
    {
        return route('invitation.show', ['slug' => $this->slug, 'token' => '']);
    }
}
