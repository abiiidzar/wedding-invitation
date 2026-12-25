<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'key',
        'value',
        'group',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    // Relationships
    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    // Scopes
    public function scopeGeneral($query)
    {
        return $query->where('group', 'general');
    }

    public function scopeSeo($query)
    {
        return $query->where('group', 'seo');
    }

    public function scopeSocial($query)
    {
        return $query->where('group', 'social');
    }

    public function scopeDesign($query)
    {
        return $query->where('group', 'design');
    }

    // Helpers
    public static function getValue($invitationId, $key, $default = null)
    {
        $setting = self::where('invitation_id', $invitationId)
                       ->where('key', $key)
                       ->first();

        return $setting ? $setting->value : $default;
    }

    public static function setValue($invitationId, $key, $value, $group = 'general')
    {
        return self::updateOrCreate(
            [
                'invitation_id' => $invitationId,
                'key' => $key,
            ],
            [
                'value' => $value,
                'group' => $group,
            ]
        );
    }

    public static function getGroup($invitationId, $group)
    {
        return self::where('invitation_id', $invitationId)
                   ->where('group', $group)
                   ->pluck('value', 'key')
                   ->toArray();
    }
}
