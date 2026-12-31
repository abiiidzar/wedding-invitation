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
    public static function make(string $slug): array
    {
        $assets = "assets/demo/$slug";
        $invitation = new Invitation(['slug' => 'demo', 'title' => 'Pernikahan Arga & Laras']);
        $invitation->setRelation('theme', null);
        $invitation->setRelation('couple', new Couple([
            'cover_image' => asset("$assets/cover.webp"),
            'groom_photo' => asset("$assets/groom.webp"),
            'bride_photo' => asset("$assets/bride.webp"),
            'groom_name' => 'Arga Pradana', 'groom_nickname' => 'Arga',
            'groom_parents' => 'Bapak Hendra dan Ibu Ratna',
            'bride_name' => 'Laras Wulandari', 'bride_nickname' => 'Laras',
            'bride_parents' => 'Bapak Bayu dan Ibu Rini',
            'quote' => 'Di antara banyak tempat yang kita singgahi, kita memilih menjadi rumah bagi satu sama lain.',
        ]));

        $venue = [
            'date' => now('Asia/Jakarta')->addMonthsNoOverflow(3)->next('Saturday')->toDateString(),
            'timezone' => 'Asia/Jakarta', 'location' => 'Taman Seroja', 'location_detail' => 'Padang, Sumatera Barat',
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Padang%2C%20Sumatera%20Barat',
        ];
        $akad = new Event(['type' => 'akad', 'name' => 'Akad Nikah', 'is_main' => true,
            'time_start' => '09:00:00', 'time_end' => '10:00:00'] + $venue);
        $reception = new Event(['type' => 'resepsi', 'name' => 'Resepsi',
            'time_start' => '11:00:00', 'time_end' => '14:00:00'] + $venue);
        // Calendar exports need distinct identifiers even for unsaved events.
        $akad->id = -1;
        $reception->id = -2;
        $invitation->setRelation('events', new Collection([$akad, $reception]));
        $moments = $slug === 'minang-premium' ? [
            ['2022-07-09', 'Pertemuan pertama', 'Kami berteduh di depan kedai yang sama. Hujan reda lebih dulu daripada obrolan kami.', 'Berdua di bangku depan kedai'],
            ['2023-09-16', 'Mengenal lebih dekat', 'Setiap akhir pekan kami bergantian memilih tempat untuk dikunjungi. Giliran Arga, kami menyusuri kota tua.', 'Berjalan di depan gedung bersejarah'],
            ['2025-07-09', 'Mengikat janji', 'Di taman tempat kami biasa berjalan sore, kami sepakat untuk mempertemukan kedua keluarga.', 'Pasangan bergandengan tangan di taman'],
            ['2026-01-10', 'Menjelang hari bahagia', 'Saat mencoba busana adat bersama, kami akhirnya bisa membayangkan hari pernikahan kami.', 'Pasangan dalam busana adat Minangkabau'],
        ] : [
            ['2022-07-09', 'Secangkir kopi', 'Kami hanya berencana minum kopi sebentar. Saat pelayan mengangkat cangkir kedua, kami sudah membuat janji untuk bertemu lagi.', 'Berdua di meja kafe'],
            ['2023-09-16', 'Menjelajah bersama', 'Kami bangun sebelum subuh untuk mengejar matahari terbit. Sampai sekarang, perjalanan itu masih jadi favorit kami.', 'Pasangan berjalan di antara bebatuan'],
            ['2025-07-09', 'Sebuah janji', 'Tiga tahun setelah pertemuan pertama, kami kembali ke kedai itu. Kali ini ada cincin di antara dua cangkir kopi.', 'Cincin di jari mempelai'],
            ['2026-01-10', 'Selamanya', 'Di sela persiapan pernikahan, kami menyisihkan satu sore untuk berjalan berdua dan membicarakan rumah pertama kami.', 'Pasangan berbaju putih di halaman rumah'],
        ];
        $stories = new Collection;
        $gallery = new Collection;
        foreach ($moments as $index => [$date, $title, $description, $alt]) {
            $photo = asset(sprintf('%s/%02d.webp', $assets, $index + 1));
            $stories->push(new Story(compact('date', 'title', 'description', 'photo')));
            $gallery->push(new Gallery(['type' => 'photo', 'file_path' => $photo, 'is_visible' => true, 'alt_text' => $alt]));
        }
        $invitation->setRelation('stories', $stories);
        $invitation->setRelation('galleries', $gallery);
        $invitation->setRelation('gifts', new Collection([
            new Gift(['is_active' => true, 'bank_name' => 'Contoh saja, bukan untuk transfer',
                'account_number' => 'DEMO-XXXX', 'account_holder' => 'Arga dan Laras']),
        ]));
        $invitation->setRelation('musics', new Collection);
        $invitation->setRelation('settings', new Collection);

        return ['mode' => 'demo', 'isPublic' => false] + InvitationTemplateData::make($invitation, null);
    }
}
