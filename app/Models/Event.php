<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'invitation_id',
        'type',
        'name',
        'description',
        'date',
        'time_start',
        'time_end',
        'timezone',
        'location',
        'location_detail',
        'maps_url',
        'latitude',
        'longitude',
        'maps_embed',
        'qr_code',
        'qr_code_location',
        'order',
        'is_main',
    ];

    protected $casts = [
        'date' => 'date',
        'time_start' => 'datetime:H:i',
        'time_end' => 'datetime:H:i',
        'is_main' => 'boolean',
    ];

    // Relationships
    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    // Scopes
    public function scopeAkad($query)
    {
        return $query->where('type', 'akad');
    }

    public function scopeResepsi($query)
    {
        return $query->where('type', 'resepsi');
    }

    public function scopeNgunduhMantu($query)
    {
        return $query->where('type', 'ngunduh_mantu');
    }

    public function scopeMain($query)
    {
        return $query->where('is_main', true);
    }

    // Helpers
    public function getTypeLabelAttribute()
    {
        return [
            'akad' => 'Akad Nikah',
            'resepsi' => 'Resepsi',
            'ngunduh_mantu' => 'Ngunduh Mantu',
            'other' => 'Acara Lainnya',
        ][$this->type] ?? $this->type;
    }

    public function getFormattedDateAttribute()
    {
        return $this->date->format('l, d F Y');
    }

    public function getFormattedTimeAttribute()
    {
        return $this->time_start->format('H:i') . ' - ' . ($this->time_end ? $this->time_end->format('H:i') : 'Selesai');
    }

    public function getMapsEmbedAttribute()
    {
        if ($this->maps_embed) {
            return $this->maps_embed;
        }

        if ($this->maps_url) {
            // Convert to embed URL if needed
            return $this->maps_url;
        }

        return null;
    }

    public function getQrCodeUrlAttribute()
    {
        return $this->qr_code ? asset('storage/' . $this->qr_code) : null;
    }

    public function getLocationLinkAttribute()
    {
        return "https://www.google.com/maps/search/?api=1&query=" . urlencode($this->location);
    }
}
