<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use App\Models\Invitation;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $invitation = Invitation::first();

        if (!$invitation) {
            $this->command->error('❌ No invitation found! Run InvitationSeeder first.');
            return;
        }

        $galleries = [
            [
                'invitation_id' => $invitation->id,
                'type' => 'photo',
                'file_path' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?w=600&h=750&fit=crop&auto=format',
                'caption' => 'Pre-wedding di pantai',
                'order' => 1,
                'is_cover' => true,
                'is_visible' => true,
            ],
            [
                'invitation_id' => $invitation->id,
                'type' => 'photo',
                'file_path' => 'https://images.unsplash.com/photo-1606800052052-a08af7148866?w=600&h=400&fit=crop&auto=format',
                'caption' => 'Momen manis bersama',
                'order' => 2,
                'is_cover' => false,
                'is_visible' => true,
            ],
            [
                'invitation_id' => $invitation->id,
                'type' => 'photo',
                'file_path' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=600&h=550&fit=crop&auto=format',
                'caption' => 'Di taman kota',
                'order' => 3,
                'is_cover' => false,
                'is_visible' => true,
            ],
            [
                'invitation_id' => $invitation->id,
                'type' => 'photo',
                'file_path' => 'https://images.unsplash.com/photo-1537633552985-df8429e8048b?w=600&h=820&fit=crop&auto=format',
                'caption' => 'Foto studio',
                'order' => 4,
                'is_cover' => false,
                'is_visible' => true,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }

        $this->command->info('✅ Galleries seeded successfully!');
    }
}
