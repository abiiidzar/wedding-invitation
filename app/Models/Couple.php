<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Couple extends Model
{
    use HasFactory;

    protected $table = 'couples';
    protected $fillable = [
        'invitation_id',
        'groom_name',
        'groom_nickname',
        'groom_parents',
        'groom_photo',
        'groom_instagram',
        'groom_facebook',
        'bride_name',
        'bride_nickname',
        'bride_parents',
        'bride_photo',
        'bride_instagram',
        'bride_facebook',
        'cover_image',
        'cover_video',
        'cover_video_thumbnail',
        'description',
        'quote',
        'groom_description',
        'bride_description',
        'social_media',
        'wedding_date',
    ];

    protected function casts(): array
    {
        return [
            'social_media' => 'array',
            'wedding_date' => 'date',
        ];
    }

    // Relationships
    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    // Helpers
    public function getFullNameAttribute()
    {
        return "{$this->groom_name} & {$this->bride_name}";
    }

        public function getGroomPhotoUrlAttribute()
    {
        if (str_starts_with($this->groom_photo, 'http')) {
            return $this->groom_photo;
        }
        // Ganti URL di bawah ini
        return $this->groom_photo ? asset('storage/' . $this->groom_photo) : 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=300&h=300&fit=crop&auto=format';
    }

    public function getBridePhotoUrlAttribute()
    {
        if (str_starts_with($this->bride_photo, 'http')) {
            return $this->bride_photo;
        }
        // Ganti URL di bawah ini
        return $this->bride_photo ? asset('storage/' . $this->bride_photo) : 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=300&h=300&fit=crop&auto=format';
    }


    public function getCoverImageUrlAttribute()
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : null;
    }

    public function getCoverVideoUrlAttribute()
    {
        return $this->cover_video ? asset('storage/' . $this->cover_video) : null;
    }

    public function getSocialMediaLinksAttribute()
    {
        if (!$this->social_media) {
            return collect();
        }

        $links = [];
        $icons = [
            'facebook' => 'fab fa-facebook',
            'instagram' => 'fab fa-instagram',
            'youtube' => 'fab fa-youtube',
            'twitter' => 'fab fa-twitter',
            'tiktok' => 'fab fa-tiktok',
            'website' => 'fas fa-globe',
        ];

        foreach ($this->social_media as $key => $url) {
            if ($url) {
                $links[] = [
                    'platform' => $key,
                    'url' => $url,
                    'icon' => $icons[$key] ?? 'fas fa-link',
                ];
            }
        }

        return collect($links);
    }
}
