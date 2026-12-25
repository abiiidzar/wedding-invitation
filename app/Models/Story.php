<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'title',
        'description',
        'date',
        'location',
        'photo',
        'icon',
        'order',
        'type',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relationships
    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    // Scopes
    public function scopeMeeting($query)
    {
        return $query->where('type', 'meeting');
    }

    public function scopeDating($query)
    {
        return $query->where('type', 'dating');
    }

    public function scopeProposal($query)
    {
        return $query->where('type', 'proposal');
    }

    public function scopeEngagement($query)
    {
        return $query->where('type', 'engagement');
    }

    // Helpers
    public function getTypeLabelAttribute()
    {
        return [
            'meeting' => 'Pertemuan Pertama',
            'dating' => 'Masa Pacaran',
            'proposal' => 'Lamaran',
            'engagement' => 'Tunangan',
            'prewedding' => 'Prewedding',
            'other' => 'Lainnya',
        ][$this->type] ?? $this->type;
    }

    public function getIconClassAttribute()
    {
        return [
            'meeting' => 'fa-regular fa-handshake',
            'dating' => 'fa-regular fa-heart',
            'proposal' => 'fa-regular fa-ring',
            'engagement' => 'fa-regular fa-gem',
            'prewedding' => 'fa-regular fa-camera',
            'other' => 'fa-regular fa-star',
        ][$this->type] ?? 'fa-regular fa-circle';
    }

        public function getPhotoUrlAttribute()
    {
        if (str_starts_with($this->photo, 'http')) {
            return $this->photo;
        }
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }
}
