<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ElegantWhiteThemeSeeder extends Seeder
{
    public function run(): void
    {
        Theme::firstOrCreate(['slug' => 'elegant-white'], [
            'name' => 'Elegant White',
            'primary_color' => '#75532E',
            'secondary_color' => '#282621',
            'accent_color' => '#553919',
            'background_color' => '#FAF8F4',
            'background_value' => 'linear-gradient(#FAF8F4, #FAF8F4)',
            'font_family' => 'Cormorant Garamond, Georgia, serif',
            'is_active' => true,
            'order' => Theme::max('order') + 1,
        ]);
    }
}
