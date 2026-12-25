<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Story;
use App\Models\Invitation;

class StorySeeder extends Seeder
{
    public function run(): void
    {
        $invitation = Invitation::first();

        if (!$invitation) {
            $this->command->error('❌ No invitation found! Run InvitationSeeder first.');
            return;
        }

        $stories = [
            [
                'invitation_id' => $invitation->id,
                'title' => 'Pertemuan Pertama',
                'description' => 'Kami bertemu di acara pernikahan teman dan langsung merasa ada koneksi.',
                'date' => '2018-01-15',
                'location' => 'Padang, Sumatera Barat',
                'photo' => 'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?w=400&h=280&fit=crop&auto=format',
                'type' => 'meeting',
                'order' => 1,
            ],
            [
                'invitation_id' => $invitation->id,
                'title' => 'Masa Pacaran',
                'description' => 'Setelah beberapa bulan bertemu, kami memutuskan untuk menjalin hubungan yang lebih serius.',
                'date' => '2018-05-20',
                'location' => 'Bukittinggi, Sumatera Barat',
                'photo' => 'https://images.unsplash.com/photo-1518568814500-bf0f8d125f46?w=400&h=280&fit=crop&auto=format',
                'type' => 'dating',
                'order' => 2,
            ],
            [
                'invitation_id' => $invitation->id,
                'title' => 'Lamaran',
                'description' => 'Dengan restu orang tua, Andri melamar Putri di kediaman keluarga.',
                'date' => '2024-12-25',
                'location' => 'Padang, Sumatera Barat',
                'photo' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=400&h=280&fit=crop&auto=format',
                'type' => 'proposal',
                'order' => 3,
            ],
            [
                'invitation_id' => $invitation->id,
                'title' => 'Prewedding',
                'description' => 'Mengabadikan momen indah bersama sebelum hari bahagia.',
                'date' => '2025-05-01',
                'location' => 'Pantai Padang, Sumatera Barat',
                'photo' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=400&h=280&fit=crop&auto=format',
                'type' => 'prewedding',
                'order' => 4,
            ],
        ];

        foreach ($stories as $story) {
            Story::create($story);
        }

        $this->command->info('✅ Stories seeded successfully!');
    }
}
