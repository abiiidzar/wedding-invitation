<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Theme extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'primary_color',
        'secondary_color',
        'accent_color',
        'background_color',
        'font_family',
        'background_type',
        'background_value',
        'cover_style',
        'animation_set',
        'preview_image',
        'custom_css',
        'settings',
        'is_active',
        'is_premium',
        'price',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'custom_css' => 'array',
            'settings' => 'array',
            'is_active' => 'boolean',
            'is_premium' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    // Boot method for auto-generating slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($theme) {
            if (empty($theme->slug)) {
                $theme->slug = Str::slug($theme->name);
            }
        });
    }

    // Relationships
    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }

    public function catalogPrices(bool $defaultsOnly = false): array
    {
        $options = config('catalog.themes.'.$this->slug, []);
        $prices = [];
        foreach (array_keys(config('catalog.services')) as $key) {
            $price = $defaultsOnly ? null : ($this->settings['catalog_prices'][$key] ?? null);
            $price ??= $options[$key] ?? null;
            $prices[$key] = preg_match('/^[1-9][0-9]{0,11}$/D', (string) $price)
                ? 'Rp. '.number_format((int) $price, 0, ',', '.') : null;
        }

        return $prices;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePremium($query)
    {
        return $query->where('is_premium', true);
    }

    public function scopeFree($query)
    {
        return $query->where('is_premium', false);
    }

    // Helpers
    public function getCssVariablesAttribute()
    {
        return [
            '--primary-color' => $this->primary_color,
            '--secondary-color' => $this->secondary_color,
            '--accent-color' => $this->accent_color,
            '--background-color' => $this->background_color,
            '--font-display' => $this->font_family,
        ];
    }
        public function getPrimaryRgbAttribute()
    {
        return $this->hexToRgb($this->primary_color);
    }

    public function getSecondaryRgbAttribute()
    {
        return $this->hexToRgb($this->secondary_color);
    }

    public function getAccentRgbAttribute()
    {
        return $this->hexToRgb($this->accent_color);
    }

    private function hexToRgb($hex)
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) == 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        return "$r $g $b";
    }
}
