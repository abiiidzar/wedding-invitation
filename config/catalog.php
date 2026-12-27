<?php

return [
    // Digit internasional tanpa tanda +. Harga akhir dalam rupiah per tema dan layanan.
    'whatsapp' => env('CATALOG_WHATSAPP'),
    'themes' => [
        'minang-premium' => [
            'category' => 'Adat Minang',
            'self_service' => env('CATALOG_MINANG_PREMIUM_SELF_PRICE'),
            'full_service' => env('CATALOG_MINANG_PREMIUM_FULL_PRICE'),
        ],
        'elegant-white' => [
            'category' => 'Botani',
            'self_service' => env('CATALOG_ELEGANT_WHITE_SELF_PRICE'),
            'full_service' => env('CATALOG_ELEGANT_WHITE_FULL_PRICE'),
        ],
    ],
    'services' => [
        'self_service' => ['Buat Sendiri', 'Anda mengisi konten sesuai paket, memeriksa pratinjau, lalu menerbitkan undangan sendiri.'],
        'full_service' => ['Terima Beres', 'Anda mengirim bahan dan meninjau hasilnya. Admin mengisi konten, menangani revisi, lalu menerbitkan setelah Anda setujui.'],
    ],
];
