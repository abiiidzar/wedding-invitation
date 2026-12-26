<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invitation;
use App\Models\Couple;
use App\Models\Guest;
use App\Models\Event;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Support\Str;

class InvitationSeeder extends Seeder
{
    public function run(): void
    {
        // Get admin user
        $user = User::where('email', 'superadmin@wedding.com')->first();

        if (!$user) {
            $this->command->error('❌ Admin user not found! Run AdminUserSeeder first.');
            return;
        }

        // Get theme
        $theme = Theme::where('slug', 'minangkabau-emas')->first();

        if (!$theme) {
            $this->command->error('❌ Theme not found! Run ThemeSeeder first.');
            return;
        }

        // Create invitation
        $invitation = Invitation::create([
            'user_id' => $user->id,
            'theme_id' => $theme->id,
            'slug' => 'andri-putri-' . Str::random(6),
            'title' => 'Andri & Putri Wedding',
            'is_active' => true,
            'is_paid' => true,
            'published_at' => now(),
            'max_guests' => 500,
        ]);

        $this->command->info('📋 Invitation created: ' . $invitation->slug);

                // Create couple
        Couple::create([
            'invitation_id' => $invitation->id,
            'groom_name' => 'Andri Saputra',
            'groom_nickname' => 'Andri',
            'groom_parents' => 'Bapak Ahmad & Ibu Siti',
            'groom_instagram' => '@andri_saputra',
            'groom_description' => 'Pria baik hati yang selalu tersenyum',
            // Ganti URL di bawah ini
            'groom_photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=300&h=300&fit=crop&auto=format',
            'bride_name' => 'Putri Lestari',
            'bride_nickname' => 'Putri',
            'bride_parents' => 'Bapak Budi & Ibu Dewi',
            'bride_instagram' => '@putri_lestari',
            'bride_description' => 'Wanita cantik dengan hati yang mulia',
            // Ganti URL di bawah ini
            'bride_photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=300&h=300&fit=crop&auto=format',
            'description' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan pernikahan...',
            'quote' => 'Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan hidup dari jenismu sendiri... (QS. Ar-Rum: 21)',
            'wedding_date' => '2025-06-15',
            'social_media' => [
                'facebook' => 'https://facebook.com/andri.putri',
                'instagram' => 'https://instagram.com/andri.putri',
                'youtube' => 'https://youtube.com/andri.putri',
            ],
        ]);

        $this->command->info('💑 Couple created: Andri & Putri');

        // Create events
        $events = [
            [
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
            Event::create(array_merge($event, ['invitation_id' => $invitation->id]));
        }

        $this->command->info('📅 ' . count($events) . ' events created');

        // Create sample guests
        $guestNames = [
            'Ahmad Fauzi' => ['phone' => '081234567890', 'category' => 'keluarga'],
            'Siti Rahma' => ['phone' => '081234567891', 'category' => 'keluarga'],
            'Budi Santoso' => ['phone' => '081234567892', 'category' => 'teman'],
            'Dewi Anggraini' => ['phone' => '081234567893', 'category' => 'teman'],
            'Irfan Hakim' => ['phone' => '081234567894', 'category' => 'rekan_kerja'],
            'Rina Yuliana' => ['phone' => '081234567895', 'category' => 'rekan_kerja'],
            'Muhammad Reza' => ['phone' => '081234567896', 'category' => 'vip'],
            'Sari Fitriani' => ['phone' => '081234567897', 'category' => 'teman'],
            'Eko Prasetyo' => ['phone' => '081234567898', 'category' => 'rekan_kerja'],
            'Lina Wati' => ['phone' => '081234567899', 'category' => 'keluarga'],
        ];

        $statuses = ['unopened', 'opened', 'rsvped', 'checked_in'];
        $guestIds = [];

        foreach ($guestNames as $name => $data) {
            $guest = Guest::create([
                'invitation_id' => $invitation->id,
                'name' => $name,
                'phone' => $data['phone'],
                'email' => strtolower(str_replace(' ', '', $name)) . '@example.com',
                'category' => $data['category'],
                'status' => $statuses[array_rand($statuses)],
                'token' => Str::random(64),
                'total_views' => rand(0, 10),
            ]);

            $guestIds[] = $guest->id;
        }

        $this->command->info('👥 ' . count($guestNames) . ' guests created');

        // Create RSVPs for some guests
        $rsvpCount = 0;
        foreach (array_slice($guestIds, 0, 5) as $guestId) {
            $guest = Guest::find($guestId);
            if ($guest) {
                $guest->markAsRsvped();
                $rsvpCount++;
            }
        }

        $this->command->info('✅ ' . $rsvpCount . ' guests marked as RSVPed');

        // Get first guest for demo link
        $firstGuest = Guest::first();

                // Lampirkan musik ke undangan
        $music = \App\Models\Music::first();
        if ($music) {
            $invitation->musics()->attach($music->id, ['order' => 1, 'is_autoplay' => true]);
            $this->command->info('🎵 Music attached to invitation');
        }
        $this->command->info('✅ Invitation seeded successfully!');
        // $this->command->info("🔗 Demo URL: " . route('invitation.show', [
        //     'slug' => $invitation->slug,
        //     'token' => $firstGuest ? $firstGuest->token : 'DEMO_TOKEN'
        // ]));
        $this->command->info('👤 Login: admin@wedding.com / password');
    }
}
