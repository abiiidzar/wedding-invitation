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
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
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
