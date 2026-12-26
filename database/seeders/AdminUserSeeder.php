<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@wedding.com',
            'password' => 'password', // Biarkan cast 'hashed' di model yang bekerja
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@wedding.com',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Editor
        User::create([
            'name' => 'Editor User',
            'email' => 'editor@wedding.com',
            'password' => 'password',
            'role' => 'editor',
            'is_active' => true,
        ]);

        $this->command->info('✅ Admin users seeded successfully!');
    }
}
