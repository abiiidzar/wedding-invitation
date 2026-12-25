<?php

namespace App\View;

use Illuminate\Contracts\View\Factory;

final class InvitationTemplateResolver
{
    private const LEGACY_ALIASES = [
        'minangkabau-emas' => 'minang-premium',
        'minangkabau-hijau' => 'minang-premium',
    ];

    public function __construct(private Factory $views) {}

    public function resolve(?string $slug, bool $allowLegacy = true): ?string
    {
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug ?? '')) {
            return null;
        }

        $view = "templates.{$slug}.index";
        if ($this->views->exists($view)) {
            return $view;
        }

        if ($allowLegacy && isset(self::LEGACY_ALIASES[$slug])) {
            return $this->resolve(self::LEGACY_ALIASES[$slug], allowLegacy: false);
        }

        return null;
    }
}
