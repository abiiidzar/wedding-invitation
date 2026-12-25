<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wish extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_id',
        'invitation_id',
        'guest_name',
        'message',
        'emoji',
        'likes',
        'is_hidden',
        'is_approved',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'likes' => 'integer',
        'is_hidden' => 'boolean',
        'is_approved' => 'boolean',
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
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeVisible($query)
    {
        return $query->where('is_hidden', false)->where('is_approved', true);
    }

    // Helpers
    public function getInitialsAttribute()
    {
        $words = explode(' ', trim($this->guest_name));
        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return substr($initials, 0, 2); // Maksimal 2 huruf inisial
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
