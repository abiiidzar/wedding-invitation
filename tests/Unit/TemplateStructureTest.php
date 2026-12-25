<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class TemplateStructureTest extends TestCase
{
    public function test_invitation_templates_follow_the_blade_directory_structure(): void
    {
        $root = dirname(__DIR__, 2).'/resources/views/templates';
        $this->assertDirectoryExists($root.'/minang-premium');

        foreach (new \DirectoryIterator($root) as $template) {
            if ($template->isDot() || ! $template->isDir()) {
                continue;
            }

            $slug = $template->getFilename();
            $this->assertMatchesRegularExpression('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug);
            $this->assertFileExists("$root/$slug/index.blade.php");
            $this->assertDirectoryExists("$root/$slug/sections");
            $this->assertNotEmpty(
                glob("$root/$slug/sections/*.blade.php"),
                "Template $slug must contain at least one Blade section."
            );
        }
    }
}
