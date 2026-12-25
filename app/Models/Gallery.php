<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'type',
        'file_path',
        'thumbnail_path',
        'caption',
        'alt_text',
        'order',
        'is_cover',
        'is_visible',
    ];

    protected $casts = [
        'is_cover' => 'boolean',
        'is_visible' => 'boolean',
    ];

    // Relationships
    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    // Scopes
    public function scopePhotos($query)
    {
        return $query->where('type', 'photo');
    }

    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeCover($query)
    {
        return $query->where('is_cover', true);
    }

    // Helpers
    public function getFileUrlAttribute()
    {
        if (str_starts_with($this->file_path, 'http')) {
            return $this->file_path;
        }
        return asset('storage/' . $this->file_path);
    }

     public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_path && str_starts_with($this->thumbnail_path, 'http')) {
            return $this->thumbnail_path;
        }
        return $this->thumbnail_path ? asset('storage/' . $this->thumbnail_path) : null;
    }
    
    public function getTypeIconAttribute()
    {
        return $this->type === 'video'
            ? '<i class="fas fa-play-circle"></i>'
            : '<i class="fas fa-image"></i>';
    }

    public function isVideo()
    {
        return $this->type === 'video';
    }

    public function isPhoto()
    {
        return $this->type === 'photo';
    }
}
