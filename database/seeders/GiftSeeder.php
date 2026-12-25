<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gift;
use App\Models\Invitation;

class GiftSeeder extends Seeder
{
    public function run(): void
    {
        $invitation = Invitation::first();

        if (!$invitation) {
            $this->command->error('❌ No invitation found! Run InvitationSeeder first.');
            return;
        }

        $gifts = [
            [
                'invitation_id' => $invitation->id,
                'bank_name' => 'BCA',
                'account_number' => '1234567890',
                'account_holder' => 'Andri Saputra & Putri Lestari',
                'icon' => 'fa-regular fa-building-columns',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'invitation_id' => $invitation->id,
                'bank_name' => 'Mandiri',
                'account_number' => '0987654321',
                'account_holder' => 'Andri Saputra & Putri Lestari',
                'icon' => 'fa-regular fa-building-columns',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'invitation_id' => $invitation->id,
                'bank_name' => 'BNI',
                'account_number' => '5678901234',
                'account_holder' => 'Andri Saputra & Putri Lestari',
                'icon' => 'fa-regular fa-building-columns',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($gifts as $gift) {
            Gift::create($gift);
        }

        $this->command->info('✅ Gifts seeded successfully!');
    }
}
