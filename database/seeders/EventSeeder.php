<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Invitation;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $invitation = Invitation::first();

        if (!$invitation) {
            $this->command->error('❌ No invitation found! Run InvitationSeeder first.');
            return;
        }

        $events = [
            [
                'invitation_id' => $invitation->id,
                'type' => 'akad',
                'name' => 'Akad Nikah',
                'description' => 'Acara akad nikah akan dilaksanakan dengan khidmat',
                'date' => '2025-06-15',
                'time_start' => '09:00:00',
                'time_end' => '11:00:00',
                'location' => 'Masjid Raya Sumatera Barat',
                'location_detail' => 'Jl. Masjid Raya No. 1, Padang',
                'maps_url' => 'https://maps.google.com/maps?q=Masjid+Raya+Sumatera+Barat',
                'order' => 1,
                'is_main' => true,
            ],
            [
                'invitation_id' => $invitation->id,
                'type' => 'resepsi',
                'name' => 'Resepsi Pernikahan',
                'description' => 'Meriahkan resepsi pernikahan bersama keluarga dan kerabat',
                'date' => '2025-06-15',
                'time_start' => '14:00:00',
                'time_end' => '20:00:00',
                'location' => 'Gedung Serbaguna Padang',
                'location_detail' => 'Jl. Sudirman No. 45, Padang',
                'maps_url' => 'https://maps.google.com/maps?q=Gedung+Serbaguna+Padang',
                'order' => 2,
                'is_main' => true,
            ],
            [
                'invitation_id' => $invitation->id,
                'type' => 'ngunduh_mantu',
                'name' => 'Ngunduh Mantu',
                'description' => 'Acara ngunduh mantu di rumah mempelai putri',
                'date' => '2025-06-22',
                'time_start' => '18:00:00',
                'time_end' => '22:00:00',
                'location' => 'Rumah Mempelai Putri',
                'location_detail' => 'Jl. Merdeka No. 10, Padang',
                'maps_url' => 'https://maps.google.com/maps?q=Rumah+Mempelai+Putri',
                'order' => 3,
                'is_main' => false,
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        $this->command->info('✅ Events seeded successfully!');
    }
}
