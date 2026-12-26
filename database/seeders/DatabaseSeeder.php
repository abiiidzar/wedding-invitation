<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');

        // Data dasar
        $this->call([
            ThemeSeeder::class,
            AdminUserSeeder::class,
            MusicSeeder::class,
        ]);

        // Data dummy untuk demo (InvitationSeeder sudah mencakup Couple, Events, Guests, RSVP)
        $this->call([
            InvitationSeeder::class,
            StorySeeder::class,
            GallerySeeder::class,
            GiftSeeder::class,
            SettingSeeder::class,
            // VisitorLogSeeder::class, // Uncomment jika perlu
        ]);

        $this->command->info('✅ All seeders completed successfully!');
        $this->command->info('🎉 Database seeded with demo data!');
        $this->command->info('👤 Login: superadmin@wedding.com / password');
    }
}
