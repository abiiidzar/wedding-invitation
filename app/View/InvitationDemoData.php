<?php

namespace App\View;

use App\Models\Couple;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Gift;
use App\Models\Invitation;
use App\Models\Story;
use Illuminate\Database\Eloquent\Collection;

final class InvitationDemoData
{
    public static function make(): array
    {
        $invitation = new Invitation(['slug' => 'demo', 'title' => 'Pernikahan Arga & Laras']);
        $invitation->setRelation('theme', null);
        $invitation->setRelation('couple', new Couple([
            'groom_name' => 'Arga Pradana', 'groom_nickname' => 'Arga',
            'groom_parents' => 'Bapak Hendra dan Ibu Ratna',
            'bride_name' => 'Laras Wulandari', 'bride_nickname' => 'Laras',
            'bride_parents' => 'Bapak Bayu dan Ibu Rini',
            'quote' => 'Di antara banyak tempat yang kita singgahi, kita memilih menjadi rumah bagi satu sama lain.',
        ]));

        $venue = [
            'date' => now('Asia/Jakarta')->addMonthsNoOverflow(3)->next('Saturday')->toDateString(),
            'timezone' => 'Asia/Jakarta', 'location' => 'Taman Seroja', 'location_detail' => 'Padang, Sumatera Barat',
        ];
        $akad = new Event(['type' => 'akad', 'name' => 'Akad Nikah', 'is_main' => true,
            'time_start' => '09:00:00', 'time_end' => '10:00:00'] + $venue);
        $reception = new Event(['type' => 'resepsi', 'name' => 'Resepsi',
            'time_start' => '11:00:00', 'time_end' => '14:00:00'] + $venue);
        // Calendar exports need distinct identifiers even for unsaved events.
        $akad->id = -1;
        $reception->id = -2;
        $invitation->setRelation('events', new Collection([$akad, $reception]));
        $invitation->setRelation('stories', new Collection([
            new Story(['title' => 'Satu meja di tepi danau', 'date' => '2022-07-09',
                'description' => 'Hujan membuat kami berbagi meja di sebuah kedai kecil. Dua cangkir kopi kemudian, hujan sudah reda, tetapi kami masih bercerita.']),
            new Story(['title' => 'Kembali ke kedai itu', 'date' => '2025-07-09',
                'description' => 'Tiga tahun kemudian kami duduk di meja yang sama. Kali ini, di antara dua cangkir kopi, ada sepasang cincin.']),
        ]));
        $invitation->setRelation('galleries', new Collection([
            new Gallery(['type' => 'photo', 'file_path' => asset('demo/danau.svg'), 'is_visible' => true,
                'is_cover' => true, 'alt_text' => 'Ilustrasi matahari terbenam di balik danau']),
            new Gallery(['type' => 'photo', 'file_path' => asset('demo/cincin.svg'), 'is_visible' => true,
                'alt_text' => 'Ilustrasi sepasang cincin di atas surat']),
        ]));
        $invitation->setRelation('gifts', new Collection([
            new Gift(['is_active' => true, 'bank_name' => 'Contoh saja, bukan untuk transfer',
                'account_number' => 'DEMO-XXXX', 'account_holder' => 'Arga dan Laras']),
        ]));
        $invitation->setRelation('musics', new Collection);
        $invitation->setRelation('settings', new Collection);

        return ['mode' => 'demo', 'isPublic' => false] + InvitationTemplateData::make($invitation, null);
    }
}
