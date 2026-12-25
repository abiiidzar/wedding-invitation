<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RSVP extends Model
{
    use HasFactory;


    protected $table = 'rsvps';
    protected $fillable = [
        'guest_id',
        'invitation_id',
        'attendance',
        'guest_count',
        'message',
        'dietary_restrictions',
        'special_requests',
        'ip_address',
        'user_agent',
    ];

    // Relationships
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    // Scopes
    public function scopeHadir($query)
    {
        return $query->where('attendance', 'hadir');
    }

    public function scopeTidakHadir($query)
    {
        return $query->where('attendance', 'tidak_hadir');
    }

    // Helpers
    public function getTotalGuestsAttribute()
    {
        return $this->attendance === 'hadir' ? $this->guest_count : 0;
    }
}
