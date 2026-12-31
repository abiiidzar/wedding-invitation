<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guest extends Model
{
    use HasFactory;
    protected $table = 'guests';

    protected $fillable = [
        'invitation_id',
        'name',
        'nickname',
        'phone',
        'email',
        'address',
        'category',
        'relation',
        'notes',
        'token',
        'qr_code',
        'status',
        'opened_at',
        'rsvped_at',
        'checked_in_at',
        'is_sent',
        'sent_at',
        'total_views',
    ];

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'rsvped_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'sent_at' => 'datetime',
            'is_sent' => 'boolean',
        ];
    }

    // Boot method for auto-generating token
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($guest) {
            if (empty($guest->token)) {
                $guest->token = Str::random(64);
            }
        });
    }

    // Relationships
    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function rsvp()
    {
        return $this->hasOne(RSVP::class);
    }

    public function wishes()
    {
        return $this->hasMany(Wish::class);
    }

    public function visitorLogs()
    {
        return $this->hasMany(VisitorLog::class);
    }

    // Scopes
    public function scopeForInvitationLink($query, string $slug, string $token)
    {
        return $query->where('token', $token)->whereHas('invitation', fn ($q) => $q->visibleToGuests()->where('slug', $slug));
    }

    public function scopeUnopened($query)
    {
        return $query->where('status', 'unopened');
    }

    public function scopeOpened($query)
    {
        return $query->where('status', 'opened');
    }

    public function scopeRsvped($query)
    {
        return $query->where('status', 'rsvped');
    }

    public function scopeCheckedIn($query)
    {
        return $query->where('status', 'checked_in');
    }

    // Helpers
    public function getLinkAttribute()
    {
        return route('invitation.show', [
            'slug' => $this->invitation->slug,
            'token' => $this->token,
        ]);
    }

    public function getQrCodeUrlAttribute()
    {
        return $this->qr_code ? asset('storage/' . $this->qr_code) : null;
    }

    public function whatsappMessage(string $link): string
    {
        return implode("\n\n", [
            "Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i *{$this->name}* untuk menghadiri acara kami.",
            '*Berikut link undangan kami*, untuk info lengkap dari acara bisa kunjungi:',
            $link,
            'Merupakan suatu kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan untuk hadir dan memberikan doa restu.',
            '*Mohon maaf perihal undangan hanya dibagikan melalui pesan ini.*',
            'Terima kasih banyak atas perhatiannya.',
        ]);
    }

    public function getWhatsAppLinkAttribute()
    {
        return "https://wa.me/62{$this->phone}?text=" . rawurlencode($this->whatsappMessage($this->link));
    }

    public function markAsOpened()
    {
        $this->update([
            'status' => 'opened',
            'opened_at' => now(),
            'total_views' => $this->total_views + 1,
        ]);
    }

    public function markAsRsvped()
    {
        $this->update([
            'status' => 'rsvped',
            'rsvped_at' => now(),
        ]);
    }

    public function markAsCheckedIn()
    {
        $this->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);
    }
    public function getStatusLabelAttribute()
    {
        return [
            'unopened' => 'Belum Dibuka',
            'opened' => 'Sudah Dibuka',
            'rsvped' => 'Sudah RSVP',
            'checked_in' => 'Sudah Check-in',
        ][$this->status] ?? $this->status;
    }

    public function getStatusBadgeColorAttribute()
    {
        return [
            'unopened' => 'gray',
            'opened' => 'blue',
            'rsvped' => 'green',
            'checked_in' => 'purple',
        ][$this->status] ?? 'gray';
    }



    public function hasRsvped()
    {
        return $this->status === 'rsvped' || $this->status === 'checked_in';
    }

    public function getCategoryLabelAttribute()
    {
        return [
            'keluarga' => 'Keluarga',
            'teman' => 'Teman',
            'rekan_kerja' => 'Rekan Kerja',
            'vip' => 'VIP',
            'lainnya' => 'Lainnya',
        ][$this->category] ?? $this->category;
    }
}
