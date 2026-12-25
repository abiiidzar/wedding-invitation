<?php

namespace App\View;

use App\Models\Gift;
use App\Models\Guest;
use App\Models\Invitation;

final class InvitationTemplateData
{
    public static function make(Invitation $invitation, ?Guest $guest): array
    {
        $invitation->loadMissing(['theme', 'couple', 'events', 'stories', 'galleries', 'gifts', 'musics', 'settings']);

        $event = $invitation->events->firstWhere('is_main', true) ?? $invitation->events->first();
        $targetDate = null;
        if ($event?->date && $event->time_start) {
            // The database stores the local date and time separately.
            $targetDate = $event->date->copy()
                ->shiftTimezone($event->timezone ?: 'Asia/Jakarta')
                ->setTimeFrom($event->time_start)
                ->toIso8601String();
        }

        $weddingGifts = $invitation->gifts->filter(fn (Gift $gift) => $gift->is_active
            && filled($gift->bank_name) && filled($gift->account_number) && filled($gift->account_holder));

        $settings = $invitation->settings->pluck('value', 'key');
        $enabled = static function (string $key) use ($settings): bool {
            $value = $settings->get($key);

            // Older settings may contain strings rather than JSON booleans.
            return ! is_scalar($value) || blank($value)
                || filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) !== false;
        };
        $heroCountdown = $event !== null && $enabled('show_countdown');

        return [
            'invitation' => $invitation,
            'guest' => $guest,
            'isPublic' => $guest === null,
            'mode' => $guest ? 'guest' : 'public',
            'mainEvent' => $event,
            'sections' => [
                'home' => true,
                'couple' => $invitation->couple !== null && $enabled('show_couple'),
                'timeline' => $invitation->stories->isNotEmpty() && $enabled('show_timeline'),
                'events' => $event !== null && $enabled('show_events'),
                'heroCountdown' => $heroCountdown,
                'countdown' => $heroCountdown && $invitation->couple !== null,
                'gallery' => $invitation->galleries->isNotEmpty() && $enabled('show_gallery'),
                'gift' => $weddingGifts->isNotEmpty() && $enabled('show_gift'),
                'rsvp' => $enabled('allow_rsvp'),
                'wishes' => $enabled('allow_wishes'),
                'music' => $invitation->musics->isNotEmpty() && $enabled('show_music'),
            ],
            'weddingGifts' => $weddingGifts,
            'giftsWithQr' => $weddingGifts->filter(fn (Gift $gift) => filled($gift->qr_image)),
            'invitationConfig' => [
                'slug' => $invitation->slug,
                'token' => $guest?->token,
                'guestName' => $guest?->name ?? 'Tamu Undangan',
                'targetDate' => $targetDate,
            ],
        ];
    }
}
