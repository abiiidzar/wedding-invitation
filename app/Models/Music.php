<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    use HasFactory;

    protected $table = 'musics';

    protected $fillable = [
        'title',
        'artist',
        'file_path',
        'cover_image',
        'duration',
        'category',
        'is_active',
        'order',
    ];

    protected $casts = [
        'duration' => 'integer',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function invitations()
    {
        return $this->belongsToMany(Invitation::class, 'invitation_music')
                    ->withPivot('order', 'is_autoplay')
                    ->orderBy('invitation_music.order');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInstrumental($query)
    {
        return $query->where('category', 'instrumental');
    }

    public function scopePop($query)
    {
        return $query->where('category', 'pop');
    }

    public function scopeClassical($query)
    {
        return $query->where('category', 'classical');
    }

    public function scopeTraditional($query)
    {
        return $query->where('category', 'traditional');
    }

    // Helpers
    public function getFileUrlAttribute()
    {
        if (str_starts_with($this->file_path, 'http')) {
            return $this->file_path;
        }
        return asset('storage/' . $this->file_path);
    }

    public function getCoverImageUrlAttribute()
    {
        return $this->cover_image ? asset('storage/' . $this->cover_image) : null;
    }

    public function getDurationFormattedAttribute()
    {
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return sprintf('%d:%02d', $minutes, $seconds);
    }

    public function getCategoryLabelAttribute()
    {
        return [
            'instrumental' => 'Instrumental',
            'pop' => 'Pop',
            'jazz' => 'Jazz',
            'classical' => 'Klasik',
            'traditional' => 'Tradisional',
            'other' => 'Lainnya',
        ][$this->category] ?? $this->category;
    }
}
