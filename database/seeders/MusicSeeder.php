<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Music;

class MusicSeeder extends Seeder
{
    public function run(): void
    {
        $musics = [
            [
                'title' => 'Wedding March',
                'artist' => 'Mendelssohn',
                'file_path' => 'https://www.bensound.com/bensound-music/bensound-romantic.mp3',

                'duration' => 180,
                'category' => 'classical',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Canon in D',
                'artist' => 'Pachelbel',
                'file_path' => 'https://www.bensound.com/bensound-music/bensound-piano.mp3',
                'duration' => 300,
                'category' => 'classical',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'Perfect',
                'artist' => 'Ed Sheeran',
                'file_path' => 'musics/perfect.mp3',
                'duration' => 263,
                'category' => 'pop',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'title' => 'A Thousand Years',
                'artist' => 'Christina Perri',
                'file_path' => 'musics/a-thousand-years.mp3',
                'duration' => 285,
                'category' => 'pop',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'title' => 'Bidadari Surga',
                'artist' => 'Opick',
                'file_path' => 'musics/bidadari-surga.mp3',
                'duration' => 210,
                'category' => 'pop',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'title' => 'Minang Wedding Song',
                'artist' => 'Traditional',
                'file_path' => 'musics/minang-wedding.mp3',
                'duration' => 240,
                'category' => 'traditional',
                'is_active' => true,
                'order' => 6,
            ],
            [
                'title' => 'Tari Payung',
                'artist' => 'Traditional Minang',
                'file_path' => 'musics/tari-payung.mp3',
                'duration' => 195,
                'category' => 'traditional',
                'is_active' => true,
                'order' => 7,
            ],
            [
                'title' => 'Clair de Lune',
                'artist' => 'Debussy',
                'file_path' => 'musics/clair-de-lune.mp3',
                'duration' => 270,
                'category' => 'classical',
                'is_active' => true,
                'order' => 8,
            ],
        ];

        foreach ($musics as $music) {
            Music::create($music);
        }

        $this->command->info('✅ ' . count($musics) . ' music seeded successfully!');
    }
}
