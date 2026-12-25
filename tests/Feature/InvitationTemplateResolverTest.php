<?php

namespace Tests\Feature;

use App\View\InvitationTemplateResolver;
use Illuminate\Contracts\View\Factory;
use Tests\TestCase;

class InvitationTemplateResolverTest extends TestCase
{
    public function test_current_and_legacy_themes_resolve_to_the_installed_view(): void
    {
        $resolver = app(InvitationTemplateResolver::class);

        $this->assertSame('templates.minang-premium.index', $resolver->resolve('minang-premium', allowLegacy: false));
        foreach (['minangkabau-emas', 'minangkabau-hijau'] as $slug) {
            $this->assertSame('templates.minang-premium.index', $resolver->resolve($slug, allowLegacy: true));
            $this->assertNull($resolver->resolve($slug, allowLegacy: false));
        }
    }

    public function test_an_exact_view_wins_even_for_a_legacy_slug(): void
    {
        $views = $this->createStub(Factory::class);
        $views->method('exists')->willReturn(true);
        $resolver = new InvitationTemplateResolver($views);

        $this->assertSame('templates.elegant-white.index', $resolver->resolve('elegant-white'));
        $this->assertSame('templates.minangkabau-emas.index', $resolver->resolve('minangkabau-emas'));
        $this->assertSame('templates.minangkabau-emas.index', $resolver->resolve('minangkabau-emas', allowLegacy: false));
    }

    public function test_unknown_themes_do_not_use_implicit_prefix_replacements(): void
    {
        $views = $this->createStub(Factory::class);
        $views->method('exists')->willReturnCallback(fn ($view) => in_array($view, [
            'templates.minang-biru.index', 'templates.minang-premium.index',
        ], true));
        $resolver = new InvitationTemplateResolver($views);

        $this->assertNull($resolver->resolve('minangkabau-biru'));
        $this->assertNull($resolver->resolve('tidak-tersedia'));
    }

    public function test_invalid_slugs_never_reach_the_view_factory(): void
    {
        $views = $this->createMock(Factory::class);
        $views->expects($this->never())->method('exists');
        $resolver = new InvitationTemplateResolver($views);

        foreach ([null, '', ' ', 'Minang', 'a--b', 'a.b', 'a/b', "minang-premium\n"] as $slug) {
            $this->assertNull($resolver->resolve($slug));
        }
    }

    public function test_missing_alias_target_returns_null(): void
    {
        $views = $this->createStub(Factory::class);
        $views->method('exists')->willReturn(false);

        $resolver = new InvitationTemplateResolver($views);
        $this->assertNull($resolver->resolve('minangkabau-emas'));
        $this->assertNull($resolver->resolve('minangkabau-hijau'));
    }
}
