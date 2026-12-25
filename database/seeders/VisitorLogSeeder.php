<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VisitorLog;
use App\Models\Invitation;
use App\Models\Guest;

class VisitorLogSeeder extends Seeder
{
    public function run(): void
    {
        $invitation = Invitation::first();
        $guest = Guest::first();

        if (!$invitation) {
            $this->command->error('❌ No invitation found! Run InvitationSeeder first.');
            return;
        }

        $logs = [
            [
                'invitation_id' => $invitation->id,
                'guest_id' => $guest?->id,
                'session_id' => 'session_' . uniqid(),
                'ip_address' => '192.168.1.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'device_type' => 'desktop',
                'browser' => 'Chrome',
                'os' => 'Windows',
                'country' => 'Indonesia',
                'city' => 'Padang',
                'referrer' => 'https://google.com',
                'page_url' => '/invitation/andri-putri-xxxxxx',
                'duration' => 120,
                'scroll_depth' => 75,
                'visited_at' => now()->subDays(5),
            ],
            [
                'invitation_id' => $invitation->id,
                'guest_id' => $guest?->id,
                'session_id' => 'session_' . uniqid(),
                'ip_address' => '192.168.1.2',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X) AppleWebKit/605.1.15',
                'device_type' => 'mobile',
                'browser' => 'Safari',
                'os' => 'iOS',
                'country' => 'Indonesia',
                'city' => 'Jakarta',
                'referrer' => 'https://instagram.com',
                'page_url' => '/invitation/andri-putri-xxxxxx',
                'duration' => 85,
                'scroll_depth' => 90,
                'visited_at' => now()->subDays(3),
            ],
            [
                'invitation_id' => $invitation->id,
                'guest_id' => $guest?->id,
                'session_id' => 'session_' . uniqid(),
                'ip_address' => '192.168.1.3',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'device_type' => 'desktop',
                'browser' => 'Firefox',
                'os' => 'Windows',
                'country' => 'Indonesia',
                'city' => 'Bandung',
                'referrer' => 'https://facebook.com',
                'page_url' => '/invitation/andri-putri-xxxxxx',
                'duration' => 45,
                'scroll_depth' => 30,
                'visited_at' => now()->subDays(1),
            ],
        ];

        foreach ($logs as $log) {
            VisitorLog::create($log);
        }

        $this->command->info('✅ Visitor logs seeded successfully!');
    }
}
