<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'bank_name',
        'account_number',
        'account_holder',
        'qr_image',
        'icon',
        'address',
        'address_notes',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Helpers
    public function getQrImageUrlAttribute()
    {
        return $this->qr_image ? asset('storage/' . $this->qr_image) : null;
    }

    public function getIconClassAttribute()
    {
        return $this->icon ?? 'fa-regular fa-building-columns';
    }

    public function getMaskedAccountNumberAttribute()
    {
        if (strlen($this->account_number) <= 4) {
            return $this->account_number;
        }

        $visible = substr($this->account_number, -4);
        $masked = str_repeat('*', strlen($this->account_number) - 4);

        return $masked . $visible;
    }

    public function getBankLogoAttribute()
    {
        $logos = [
            'BCA' => 'bca.png',
            'Mandiri' => 'mandiri.png',
            'BNI' => 'bni.png',
            'BRI' => 'bri.png',
            'BTN' => 'btn.png',
            'CIMB' => 'cimb.png',
            'Danamon' => 'danamon.png',
            'Permata' => 'permata.png',
            'OCBC' => 'ocbc.png',
            'Maybank' => 'maybank.png',
            // Tambahkan bank lain sesuai kebutuhan
        ];

        return $logos[$this->bank_name] ?? 'default-bank.png';
    }
}
