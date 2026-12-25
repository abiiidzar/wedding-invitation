<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;
use App\Models\Invitation;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $invitation = Invitation::first();

        if (!$invitation) {
            $this->command->error('❌ No invitation found! Run InvitationSeeder first.');
            return;
        }

        $settings = [
            [
                'invitation_id' => $invitation->id,
                'key' => 'site_title',
                'value' => 'Andri & Putri Wedding',
                'group' => 'general',
            ],
            [
                'invitation_id' => $invitation->id,
                'key' => 'meta_description',
                'value' => 'Undangan pernikahan digital Andri & Putri dengan adat Minangkabau modern.',
                'group' => 'seo',
            ],
            [
                'invitation_id' => $invitation->id,
                'key' => 'meta_keywords',
                'value' => 'undangan, pernikahan, digital, minangkabau',
                'group' => 'seo',
            ],
            [
                'invitation_id' => $invitation->id,
                'key' => 'og_image',
                'value' => 'og-image.jpg',
                'group' => 'seo',
            ],
            [
                'invitation_id' => $invitation->id,
                'key' => 'facebook_app_id',
                'value' => '123456789',
                'group' => 'social',
            ],
            [
                'invitation_id' => $invitation->id,
                'key' => 'whatsapp_message',
                'value' => 'Assalamualaikum, saya mengundang Anda untuk hadir di pernikahan kami.',
                'group' => 'social',
            ],
            [
                'invitation_id' => $invitation->id,
                'key' => 'allow_rsvp',
                'value' => 'true',
                'group' => 'general',
            ],
            [
                'invitation_id' => $invitation->id,
                'key' => 'allow_wishes',
                'value' => 'true',
                'group' => 'general',
            ],
            [
                'invitation_id' => $invitation->id,
                'key' => 'show_guest_list',
                'value' => 'true',
                'group' => 'general',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        $this->command->info('✅ Settings seeded successfully!');
    }
}
