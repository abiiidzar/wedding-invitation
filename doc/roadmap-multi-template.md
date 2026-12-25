# Roadmap Multi-Template Wedding Invitation

**Status:** Phase 1 selesai (5/5). Phase 2 selesai (6/6). Phase 3 selesai (8/8). Phase 4 selesai (7/7), termasuk penyempurnaan Kalender. Phase 5: 2/17 (11,76%). Total: 28/94 task (29,79%). Menunggu persetujuan untuk Task 5.3.

**Tujuan:** Pelanggan memilih desain dan cara pengerjaan sebelum memesan. Setelah pesanan dikonfirmasi, hanya admin yang berwenang dapat menetapkan atau mengganti template atas permintaan pelanggan. Pergantian tidak menghapus data undangan. Pratinjau tidak mengubah undangan yang sudah terbit. Desain Minang Premium tetap dipertahankan.

## Model layanan hibrida

Bagian ini adalah rencana produk, bukan fitur yang sudah diterapkan. Kedua layanan menggunakan satu katalog, satu sistem login, dan satu dashboard pelanggan. Template menentukan desain, paket menentukan fitur dan batas penggunaan, sedangkan layanan menentukan siapa yang mengerjakan isi undangan.

### Alur versi pertama

1. Pengunjung melihat katalog dan demo publik tanpa login, lalu memilih template serta **Buat Sendiri** atau **Terima Beres**. Tampilkan harga per kombinasi template dan layanan. Nominal, batas fitur, dan jatah revisi belum ditetapkan.
2. **Pesan Tema** membuka WhatsApp admin dengan nama dan kode template serta layanan pilihan. Pemesanan tidak langsung memberikan akses atau mengubah undangan.
3. Admin mengonfirmasi pesanan dan pembayaran secara manual, membuat atau memilih akun pelanggan, lalu menetapkan undangan, template, layanan, masa aktif, dan batas tamu.
4. Admin memberikan akses setelah pesanan siap. Akun baru menerima tautan aktivasi untuk membuat kata sandi sendiri. Registrasi publik dinonaktifkan untuk versi awal.
5. **Buat Sendiri:** pelanggan mengisi konten, memeriksa pratinjau, lalu memublikasikan. **Terima Beres:** pelanggan menyerahkan bahan kepada admin, meninjau pratinjau, dan meminta revisi atau menyetujui hasil. Admin memublikasikan setelah disetujui.
6. Kedua layanan menyediakan akses untuk membagikan undangan dan mengelola tamu. Jika pelanggan Terima Beres tidak ingin login, admin dapat membantu distribusi dan mencatat persetujuan yang diterima di luar dashboard.

### Hak akses per undangan

| Tindakan | Buat Sendiri (`self_service`) | Terima Beres (`full_service`) |
|---|---|---|
| Melihat pratinjau pribadi | Tema yang ditetapkan | Tema yang ditetapkan |
| Mempelai, acara, cerita, foto, video, musik dan hadiah | Edit sesuai paket | Lihat dan minta revisi ke admin |
| Memilih varian warna dalam tema | Jika paket mengizinkan | Melalui admin |
| Publikasi | Pelanggan jika syarat terpenuhi | Admin setelah persetujuan pelanggan |
| Daftar tamu, berbagi tautan, RSVP, ucapan dan statistik | Undangan sendiri | Undangan sendiri |
| Membuat undangan, mengganti tema, layanan, harga, pembayaran, masa aktif atau kuota | Hanya admin berwenang | Hanya admin berwenang |

**Prinsip akses:** gunakan satu role `customer`. Periksa kepemilikan dan jenis layanan untuk setiap undangan di server, bukan hanya lewat menu. Satu akun dapat memiliki dua pesanan dengan layanan berbeda. Admin hanya mengelola pesanan dalam cakupan izinnya. Tamu undangan bukan pengguna dashboard.

**Usulan data:** pertahankan `invitations.user_id` untuk pemilik dan `theme_id` untuk desain. Usulkan `invitations.service_type` untuk layanan dan `managed_by` hanya bila perlu melacak admin penanggung jawab. Tidak perlu `theme_locked` selama kedua layanan melarang pelanggan mengganti template. Tentukan perlakuan undangan lama sebelum migrasi. Tabel `orders` belum wajib untuk pemesanan manual.

**Setelah versi pertama:** tahap semiotomatis dapat menambahkan formulir pesanan, invoice, unggah bukti bayar, verifikasi admin dan pelacakan status. Tahap otomatis dapat menambahkan checkout, payment gateway, aktivasi, perpanjangan, promo dan notifikasi. Upgrade Buat Sendiri ke Terima Beres harus mempertahankan akun, konten, tamu dan URL setelah admin mengonfirmasi selisih harga. Pengembangan lanjutan ini belum termasuk dalam hitungan task.

## Aturan pengerjaan

1. Kerjakan hanya satu task yang telah disetujui. Persetujuan untuk satu task tidak berlaku untuk seluruh fase.
2. Sebelum mulai, jelaskan tujuan, alasan, ruang lingkup, dan file yang akan terdampak.
3. Jangan melakukan refactor di luar ruang lingkup. Catat temuan tambahan sebagai usulan terpisah.
4. Minta persetujuan sebelum menghapus fitur, mengubah desain yang disepakati, atau mengubah database. Jelaskan dampaknya terlebih dahulu.
5. Setelah implementasi, lakukan pengujian dan jelaskan cara memeriksa hasilnya secara manual.
6. Laporkan hasil setiap task menggunakan format di akhir dokumen. Tandai `[x]` hanya jika pekerjaan dan pemeriksaan selesai. Jika ada kendala, biarkan `[ ]` dan catat kendalanya.
7. Berhenti setelah laporan. Tunggu persetujuan sebelum memulai task berikutnya.

Perbarui status dan checklist ini setiap kali task selesai diverifikasi. Selama Phase 1, hanya roadmap ini yang boleh diperbarui. Sampaikan laporan audit di percakapan.

## Phase 1: Analisis dan perencanaan

**Hasil:** Peta alur sistem saat ini dan rekomendasi bagian yang perlu dipertahankan, diubah, atau ditambahkan. Seluruh fase ini hanya membaca dan menganalisis.

- [x] **1.1** Audit struktur proyek dan alur undangan. Telusuri route, controller admin dan frontend, pengambilan data, pemilihan tema, serta pemanggilan Blade. Sajikan diagram alur, temuan, dan rekomendasi.
- [x] **1.2** Audit struktur database dan relasi model `Theme` dengan undangan.
- [x] **1.3** Audit seluruh section Minang Premium, data yang digunakan, dan ketergantungan antarbagian.
- [x] **1.4** Petakan kode yang bisa digunakan bersama dan kode khusus tiap template.
- [x] **1.5** Usulkan standar struktur template berdasarkan hasil audit.

### Catatan audit (belum diperbaiki)

- **1.1:** Preview admin memakai tautan tamu pertama dan dapat mengubah statistik kunjungannya.
- **1.2:** Dari 9 tema aktif di database lokal, hanya 1 memiliki folder Blade. Jangan hapus tema yang digunakan: `ON DELETE CASCADE` pada `invitations.theme_id` ikut menghapus undangan terkait.
- **1.3:** Audit statis 27 file section: 12 dipanggil langsung, 15 tidak. `wedding-gift.blade.php` menampilkan QR Wikipedia sebagai QRIS. Jangan gunakan untuk pembayaran. Tanggal, navigasi, dan fungsi ucapan perlu diselaraskan. Tampilan belum diuji di browser.

### 1.4: Batas logika bersama dan desain tema (usulan)

`front/invitation/show.blade.php` memakai `x-layouts.guest` dan komponen `x-front.*`. Minang Premium memiliki `index.blade.php` dan `invitationApp()` sendiri. Fungsi musik dan scroll di `components/layouts/guest.blade.php` tidak otomatis tersedia di Minang Premium. Evaluasi implementasi yang ada sebelum membuat komponen baru.

| Fitur | Gunakan bersama | Tetap di tiap tema |
|---|---|---|
| Pembukaan dan musik | Status terbuka, putar/jeda, penanganan audio gagal | Cover, transisi, posisi dan bentuk kontrol |
| Acara dan countdown | Satu waktu acuan, hitungan dan kondisi tanpa tanggal | Susunan acara, bentuk dan jumlah tampilan timer |
| RSVP dan ucapan | Permintaan ke server, status kirim, pesan gagal dan aksi suka | Susunan form, kartu ucapan dan umpan balik visual |
| Hadiah dan galeri | Data valid, salin rekening, sumber URL media | Kartu rekening, bingkai foto, tata letak dan transisi galeri |
| Navigasi | Status section aktif dan scroll ke target yang tersedia | Urutan section, ikon, posisi dan animasi menu |
| CSS | Utilitas dasar dan nama variabel warna yang konsisten | Palet, font, ornamen dan animasi khas |

Komponen Blade hanya perlu dibagi jika struktur dan perilakunya sama. Contoh: `x-front.countdown-box` dipakai hero Minang, tetapi kelas `gold-text` dan `glass-card` tidak wajib untuk tema lain. Uji kedua jalur tampilan setelah pemisahan logika.

### 1.5: Standar template (usulan, belum diterapkan)

**Standar ikon (diterapkan pada 4.2):** Gunakan SVG atau aset ikon sesuai tema untuk navigasi, tombol, status dan dekorasi undangan, bukan emoji bawaan sistem. Jangan menyaring emoji yang ditulis pelanggan atau tamu.

**Prinsip:** Tema menentukan tampilan dan urutan section. Data, aturan bisnis, dan interaksi yang sama tidak disalin ke setiap tema. Standar ini tidak mengharuskan desain baru mengikuti layout Minang Premium.

#### Struktur dan penamaan

Contoh target untuk satu tema. Buat hanya file dan folder yang dibutuhkan.

```text
resources/views/templates/<slug>/
  index.blade.php            # Halaman utama, urutan dan kondisi section
  sections/                  # Tampilan milik tema
    cover.blade.php
    hero.blade.php
    couple-profile.blade.php
    event-info.blade.php
resources/views/components/front/  # Komponen Blade yang benar-benar dipakai bersama
resources/js/invitation/            # Perilaku bersama, dimuat melalui Vite
resources/css/app.css              # Tailwind dan utilitas global
public/themes/<slug>/
  css/style.css              # Gaya khusus tema
  js/script.js               # Interaksi khusus jika diperlukan
  images/                    # Ilustrasi dan latar bawaan
  ornaments/                 # Motif dekoratif
  fonts/                     # Font lokal yang berlisensi sesuai
  preview.webp               # Thumbnail katalog
```

- Gunakan huruf kecil dan tanda hubung untuk slug, folder dan file. Contoh: `elegant-white` mengarah ke `templates.elegant-white.index`. Nama pemasaran boleh berubah tanpa mengganti slug.
- Gunakan nama section yang sudah aktif jika fungsinya sama, misalnya `couple-profile` dan `love-story`. Nama file tidak menentukan ID navigasi. Setiap target harus unik, terlihat, dan tersedia saat tombol ditampilkan.
- Muat aset tema aktif melalui `asset('themes/<slug>/...')` berdasarkan slug template yang sudah ditemukan, bukan slug mentah dari URL. Jangan simpan salinan CSS/JS di folder Blade. Foto dan musik pelanggan tetap memakai URL dari data undangan, bukan folder tema.
- Pertahankan satu inisialisasi Alpine. Daftarkan perilaku bersama sebelum `Alpine.start()` pada halaman undangan. Skrip tema hanya menangani interaksi khas dan tidak mendefinisikan ulang fungsi bersama.

#### Data dan mode tampilan

| Masukan | Aturan yang diusulkan |
|---|---|
| `$invitation` | Wajib tersedia, termasuk untuk demo melalui data contoh. Gunakan relasi yang disiapkan controller, bukan query baru dari Blade. |
| `$guest` | Wajib untuk interaksi tamu personal. Pratinjau dan demo tidak memakai token tamu sungguhan. |
| `$mode` | Usulan nilai `guest`, `preview`, `demo`. Hanya mode tamu yang mencatat kunjungan atau menyimpan RSVP, ucapan dan like. Terapkan aturan di server, bukan hanya dengan menyembunyikan tombol. |
| Mempelai dan acara | Tampilkan kondisi belum lengkap di pratinjau. Gunakan satu acara acuan untuk tanggal, waktu, zona waktu dan countdown. Tanpa tanggal valid, jangan buat tanggal pengganti. |
| Konten opsional | Sembunyikan section dan tautan navigasinya bila dimatikan atau datanya kosong. Tanpa foto gunakan komposisi tanpa foto; tanpa musik jangan tampilkan kontrol. Jangan pakai QR atau data pembayaran contoh pada undangan nyata. |

#### Standar visual

- Gunakan nama variabel dari `Theme::getCssVariablesAttribute()`: `--primary-color`, `--secondary-color`, `--accent-color`, `--background-color`, `--font-display`. Batasi gaya khusus pada elemen pembungkus tema. Prioritas nilai: varian pelanggan yang valid, konfigurasi tema, lalu nilai bawaan desain.
- Setiap tema menentukan font judul dan isi, ornamen, layout desktop, serta transisi sendiri. Pertahankan tampilan Minang Premium saat menyelaraskan nama variabel. Jangan pindahkan kelas global sebelum memeriksa pemakaian oleh admin dan halaman lain.
- Rancang dari layar kecil. Periksa lebar 375, 768, 1024 dan 1440 px dengan nama panjang, foto kosong, serta beberapa acara. Pastikan teks dan navigasi tidak terpotong, fokus keyboard terlihat, dan kontrol tidak menutupi isi.
- Hormati `prefers-reduced-motion`. Konten harus tetap terbaca tanpa animasi. Mulai audio setelah interaksi pengguna dan sediakan kontrol jeda.

#### Migrasi dan penerimaan

1. Sebelum memindahkan file, catat tampilan acuan Minang Premium dengan data uji tanpa mencatat kunjungan tamu nyata. Bandingkan salinan CSS/JS di `resources/views` dan `public` sebelum memutuskan mana yang dipertahankan. Jangan hapus file alternatif tanpa persetujuan.
2. Pertahankan `theme_id` dan tautan undangan lama. Untuk dua undangan yang memakai `minangkabau-emas` atau `minangkabau-hijau`, petakan secara eksplisit ke tampilan Minang Premium yang sekarang dipakai, termasuk asetnya, sampai tersedia desain pengganti yang disetujui. Jangan jadikan pemetaan ini pilihan baru di katalog atau mengubah hak premium.
3. Pisahkan kelayakan tampil di katalog dari akses undangan lama. Tema baru harus aktif, memiliki Blade dan aset wajib, serta lolos pemeriksaan hak penggunaan. Jika tidak tersedia, jangan diam-diam menampilkan tema lain. Jangan hapus record tema untuk menyembunyikannya.
4. Untuk menambah tema, siapkan desain dan slug, buat Blade dan aset, daftarkan tema dalam keadaan nonaktif, lalu uji sebelum mengaktifkannya. Tidak perlu menambah controller per tema.
5. Pada fase implementasi, jalankan `npm run build` dan uji kedua jalur Blade dengan data uji. Bandingkan dengan tampilan acuan, cek aset, navigasi, musik, countdown, RSVP dan ucapan. Setelah tema kedua tersedia, uji pergantian bolak-balik tanpa mengubah konten, tamu, atau URL. Setelah mode preview tersedia, pastikan statistik dan respons asli tidak berubah.

## Phase 2: Fondasi multi-template

**Hasil:** Template baru dapat ditambahkan tanpa mengubah controller untuk setiap desain. Tampilan Minang Premium tidak berubah.

- [x] **2.1** Standarkan struktur folder template.
- [x] **2.2** Standarkan lokasi dan pemanggilan aset tiap template.
- [x] **2.3** Sempurnakan pemilihan template berdasarkan slug tema.
- [x] **2.4** Tetapkan data wajib dan opsional yang diterima setiap template.
- [x] **2.5** Tangani template yang tidak tersedia agar pelanggan tidak memilih desain yang salah.
- [x] **2.6** Uji kompatibilitas undangan Minang Premium yang sudah ada.

**Verifikasi 2.1:** Minang Premium sudah sesuai tanpa pemindahan file. Jalankan `php vendor/bin/phpunit tests/Unit/TemplateStructureTest.php` untuk memeriksa keberadaan Minang Premium dan struktur setiap folder tema di `resources/views/templates/`: slug kebab-case, `index.blade.php`, dan minimal satu file Blade di `sections/`. Pemeriksaan aset terpisah di Task 2.2.

**Verifikasi 2.2:** Edit CSS dan JavaScript Minang Premium hanya di `public/themes/minang-premium/`. `index.blade.php` menggunakan `$themeAsset()` dengan `?v=` berdasarkan hash isi masing-masing file. Salinan lama yang berbeda dipindahkan utuh ke `resources/archive/minang-premium/` dan tidak dimuat. Hash keempat file cocok dengan kondisi awal. Render tag Blade dan tes unit lulus; tampilan browser belum diuji.

**Verifikasi 2.3:** `App\View\InvitationTemplateResolver` memprioritaskan `templates.<slug>.index` yang tersedia. Jika tidak ada, `minangkabau-emas` dan `minangkabau-hijau` memakai alias `minang-premium`. Tidak ada penggantian awalan otomatis. Cadangan umum Minang Premium masih berlaku sampai Task 2.5. Tes: `php vendor/bin/phpunit --do-not-cache-result tests/Unit tests/Feature/InvitationTemplateResolverTest.php` (6 tes lulus, 13 asersi).

### 2.4: Data untuk kedua jalur Blade

`App\View\InvitationTemplateData::make()` menyiapkan data berikut untuk template pilihan dan `front.invitation.show`. Template baru membaca relasi yang sudah dimuat, tanpa query tambahan di Blade.

| Variabel | Ketentuan |
|---|---|
| `$invitation` | Wajib. `theme` dan `couple` boleh null. `events`, `stories`, `galleries`, `gifts`, `musics` dan `settings` berupa koleksi yang boleh kosong. |
| `$weddingGifts`, `$giftsWithQr` | Rekening aktif dan lengkap sesuai urutan relasi, serta bagian dari koleksi tersebut yang memiliki `qr_image`. Gunakan untuk tampilan hadiah, bukan relasi mentah. |
| `$sections` | Peta boolean hasil pengaturan dan ketersediaan data (lihat 3.7). Gunakan untuk bagian halaman dan tombol navigasi terkait. |
| `$guest`, `$mode`, `$isPublic` | Tamu dari undangan terkait: `guest` dan `false`. Tanpa tamu: null, `public` dan `true`. Mode publik lama bukan demo atau pratinjau Phase 6. |
| `$mainEvent` | Acara bertanda `is_main` pertama, atau acara pertama sesuai urutan. Null bila belum ada acara. Tanggal dan lokasi hero serta footer mengikuti acara ini. |
| `$invitationConfig` | Data Alpine: `slug`, `token` opsional, `guestName` dan `targetDate`. Waktu mulai memakai ISO 8601 dengan offset zona acara (default `Asia/Jakarta`). Tanpa acara tidak ada countdown atau tanggal buatan. |

**Verifikasi 2.4:** `php vendor/bin/phpunit --do-not-cache-result tests/Unit tests/Feature/InvitationTemplateResolverTest.php tests/Feature/InvitationTemplateDataTest.php` lulus (8 tes, 32 asersi). Render Blade memakai data simulasi tanpa Vite. Interaksi browser dan statistik kunjungan belum diuji.

### 2.5: Ketersediaan template

Pilihan baru di form admin dan validasi `store`/`update` hanya menerima tema aktif dengan tampilan sendiri. Undangan lama boleh mempertahankan tema nonaktif yang masih dapat dirender atau alias `minangkabau-emas` dan `minangkabau-hijau` jika target `minang-premium` tersedia. Tampilan dengan slug persis tetap diprioritaskan. Tanpa tampilan yang sesuai, admin harus memilih pengganti secara eksplisit. Tidak ada lagi cadangan umum ke Minang Premium.

**Verifikasi 2.5:** `php vendor/bin/phpunit --do-not-cache-result tests/Unit tests/Feature/InvitationTemplateResolverTest.php tests/Feature/InvitationTemplateDataTest.php tests/Feature/InvitationTemplateAvailabilityTest.php` lulus (14 tes, 127 asersi). `php -l` lulus untuk resolver, kedua controller, dan kedua file tes terkait. Pengujian HTTP dan Blade dengan SQLite `:memory:` mencakup dropdown kosong, simpan dan ganti tema, halaman detail tanpa acara, kedua alias, serta 404 tanpa perubahan statistik kunjungan pertama maupun ulang. Jalur publik tanpa tamu tetap memakai `front.invitation.show`. Data simulasi saja, tanpa Vite, browser, atau tautan tamu nyata.

### 2.6: Kompatibilitas Minang Premium

**Verifikasi 2.6:** `php vendor/bin/phpunit --do-not-cache-result tests/Unit tests/Feature/InvitationTemplateResolverTest.php tests/Feature/InvitationTemplateDataTest.php tests/Feature/InvitationTemplateAvailabilityTest.php` lulus (18 tes, 200 asersi). Undangan simulasi di SQLite `:memory:` untuk `minang-premium`, `minangkabau-emas` dan `minangkabau-hijau` mempertahankan `theme_id`, menampilkan 12 section sesuai urutan, data pasangan, acara utama, hitung mundur, galeri, hadiah, URL audio serta CSS dan JS tema berversi. Skenario HTTP alias emas menguji kunjungan awal, RSVP, kirim dan baca ucapan, kunjungan ulang tanpa mengubah waktu buka pertama atau status RSVP, serta jalur publik tanpa tambahan kunjungan.

`php -l tests/Feature/InvitationTemplateAvailabilityTest.php` dan `node --check public/themes/minang-premium/js/script.js` lulus. `npm run build -- --outDir <folder-sementara>` berhasil dengan peringatan urutan `@import` di `resources/css/app.css:7`. Render Blade diuji tanpa Vite, build diuji terpisah. Tidak membuka tautan nyata. Kesamaan visual, interaksi Alpine dan pemutaran media di browser belum diuji.

## Phase 3: Komponen bersama

**Hasil:** Logika umum digunakan bersama tanpa menyeragamkan desain. Sesuaikan daftar ini dengan audit Phase 1 agar kode yang sudah berfungsi baik tidak dipindahkan tanpa alasan.

- [x] **3.1** Pisahkan logika pemutar musik.
- [x] **3.2** Pisahkan logika hitung mundur.
- [x] **3.3** Pisahkan logika RSVP.
- [x] **3.4** Pisahkan logika ucapan dan doa.
- [x] **3.5** Pisahkan logika hadiah pernikahan.
- [x] **3.6** Pisahkan logika salin nomor rekening.
- [x] **3.7** Standarkan pengaturan section aktif dan nonaktif.
- [x] **3.8** Uji seluruh fungsi bersama.

### 3.1: Pemutar musik bersama

`resources/js/invitation/music-player.js` menyediakan `withMusic(app, volume)` melalui `Alpine.data` sebelum `Alpine.start()`. Kedua jalur memakai `x-ref="audio"`, `x-init="initMusic($el)"` dan `playMusic()` saat membuka undangan. Minang Premium mempertahankan volume bawaan tanpa tombol baru. Jalur publik mempertahankan autoplay, volume 60% saat `playMusic()` dipanggil, dan tombol putar/jeda hanya jika ada musik. Status mengikuti elemen audio; kegagalan pemutaran tidak menghalangi pembukaan undangan.

**Verifikasi 3.1:** `node --test tests/js/music-player.test.js` lulus (3 tes). `php vendor/bin/phpunit --do-not-cache-result tests/Unit tests/Feature/InvitationTemplateResolverTest.php tests/Feature/InvitationTemplateDataTest.php tests/Feature/InvitationTemplateAvailabilityTest.php` lulus (19 tes, 220 asersi). `php -l tests/Feature/InvitationTemplateDataTest.php` dan `npm run build -- --no-emptyOutDir` berhasil. Peringatan lama urutan `@import` di `resources/css/app.css:7` tetap ada. Uji Edge headless pada halaman lokal dengan bundle Vite dan audio simulasi lulus untuk inisialisasi Alpine, volume, putar/jeda dan kondisi tanpa audio. Pemutaran suara nyata dan tampilan halaman penuh di browser belum diuji.

### 3.2: Hitung mundur bersama

`resources/js/invitation/countdown.js` didaftarkan melalui `Alpine.data` sebelum `Alpine.start()`. Pada kedua jalur Blade, pembungkus konten memakai satu `x-data="countdown(targetDate)"` bila ada acara. Hero dan bagian Menghitung Hari membaca angka yang sama. Modul memakai waktu ISO 8601 beserta offset acara, menghitung ulang dari jam perangkat setiap detik, dan berhenti di nol atau saat komponen dilepas. Target kosong, tidak valid, atau sudah lewat tidak memulai timer.

**Verifikasi 3.2:** `node --test tests/js/countdown.test.js tests/js/music-player.test.js` lulus (6 tes). `php vendor/bin/phpunit --do-not-cache-result tests/Unit tests/Feature/InvitationTemplateResolverTest.php tests/Feature/InvitationTemplateDataTest.php tests/Feature/InvitationTemplateAvailabilityTest.php` lulus (19 tes, 234 asersi). `php -l` pada kedua tes Blade dan `npm run build -- --no-emptyOutDir` berhasil, dengan peringatan lama `@import` di `resources/css/app.css:7`. Edge headless memakai bundle hasil build di halaman lokal dengan jam simulasi: dua tampilan detik serempak `02/02`, `01/01`, `00/00`. Halaman penuh dan kesamaan visual belum diuji di browser. Tidak ada tautan tamu nyata yang dibuka.

### 3.3: RSVP bersama

`resources/js/invitation/rsvp-form.js` menggantikan tiga fungsi inline di kedua jalur Blade. Form tidak mengirim tanpa token, selama proses kirim, atau setelah konfirmasi. Status tamu dari server menentukan tampilan saat dibuka kembali. Pilihan tidak hadir mengirim `guest_count: null` dan disimpan sebagai nol. Permintaan JSON ke `front.rsvp.store` kini menerima kesalahan validasi 422, sedangkan permintaan form biasa tetap mendapat redirect. Tidak ada perubahan skema atau alamat endpoint.

**Verifikasi 3.3:** `node --test tests/js/*.test.js` lulus (10 tes). `php vendor/bin/phpunit --do-not-cache-result tests/Unit tests/Feature/InvitationTemplateResolverTest.php tests/Feature/InvitationTemplateDataTest.php tests/Feature/InvitationTemplateAvailabilityTest.php` lulus (20 tes, 260 asersi) dengan SQLite `:memory:`. `php -l` pada konfigurasi bootstrap dan tes terkait serta `npm run build -- --no-emptyOutDir` berhasil; peringatan lama `@import` di `resources/css/app.css:7` masih ada. Edge headless dengan bundle Vite, halaman lokal dan respons simulasi memverifikasi pencegahan klik ganda, pesan validasi, percobaan ulang dan konfirmasi sukses. Endpoint Laravel diuji terpisah, bukan melalui tautan tamu nyata.

### 3.4: Ucapan dan doa bersama

Kedua jalur Blade memakai `wishBoard(slug, token)` dari `resources/js/invitation/wish-board.js`. Tanpa slug atau token, modul tidak mengirim permintaan. GET `/invitation/{slug}/{token}/wishes` memuat ucapan yang disetujui dan tidak disembunyikan. POST ke alamat yang sama mengirim pesan 3-500 karakter. Kesalahan validasi JSON menghasilkan 422 dan draf tetap tersedia. Ucapan baru muncul paling atas setelah berhasil dikirim.

Ucapan lama dan baru diawali dengan `liking`, `liked` dan `likeFailed` bernilai `false` agar tombol aktif. POST `/wishes/{wish}/like` memakai jumlah dari server. Jika gagal, jumlah tetap dan tombol bisa dicoba lagi. Setelah sukses, tombol terkunci untuk ucapan tersebut selama halaman terbuka. Tidak ada fitur batal suka atau penyimpanan status suka per tamu setelah muat ulang.

**Verifikasi 3.4:** `node --test tests/js/*.test.js` lulus (15 tes). Suite PHPUnit terarah yang sama dengan 3.3 lulus (21 tes, 290 asersi, SQLite `:memory:`). Lint PHP, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil dengan peringatan lama `@import` di `resources/css/app.css:7`. Edge headless dengan bundle Vite dan respons simulasi menghasilkan `2,1,1,true,Baru:5,Lama:3`: dua GET termasuk percobaan ulang, satu kiriman dan satu suka meski diklik ganda. Pada ucapan lama, kegagalan suka mempertahankan angka 3 dan percobaan ulang berhasil menampilkan 9. Endpoint Laravel diuji terpisah. Halaman penuh desktop/mobile dan integrasi langsung browser ke Laravel belum diuji. Tidak ada tautan tamu nyata yang dibuka.

### 3.5: Hadiah pernikahan bersama

`InvitationTemplateData::make()` menyaring rekening aktif dengan nama bank, nomor rekening dan nama pemilik yang terisi tanpa mengubah relasi asli. Minang Premium dan jalur publik menyembunyikan bagian hadiah bila hasilnya kosong. Kedua tampilan menggunakan `qr_image_url` dari model `Gift` hanya jika `qr_image` terisi. QR Wikipedia pada temuan 1.3 tidak lagi ditampilkan. Kartu QR mencantumkan bank dan pemilik, bukan klaim QRIS terverifikasi. Logika salin tetap untuk Task 3.6.

**Verifikasi 3.5:** Suite PHPUnit terarah lulus (22 tes, 307 asersi) dengan data sintetis dan SQLite `:memory:`. Kedua jalur Blade diuji untuk rekening nonaktif, data tidak lengkap, urutan beberapa rekening, nol di awal nomor, URL QR dan tidak adanya QR dummy. `node --test tests/js/*.test.js` lulus (15 tes), lint PHP dan `git diff --check` bersih. Detektor Impeccable tidak melaporkan temuan. `npm run build -- --no-emptyOutDir` berhasil dengan peringatan lama `@import` di `resources/css/app.css:7`. Pengujian HTML tidak memverifikasi keberadaan berkas gambar, isi QR, transaksi, atau tampilan visual di browser. Tidak ada tautan tamu nyata yang dibuka.

### 3.6: Salin nomor rekening bersama

`resources/js/invitation/copy-account.js` menyediakan `copyAccount()` per kartu di kedua jalur Blade. `copyNumber($refs.accountNumber.textContent)` menyalin teks yang tampil, termasuk nol di awal. Tombol terkunci selama proses dan hanya menampilkan Disalin selama dua detik setelah clipboard mengonfirmasi keberhasilan. Jika API tidak tersedia atau akses ditolak, kartu terkait menawarkan percobaan ulang atau penyalinan manual. Timer dibersihkan saat kartu dilepas.

**Verifikasi 3.6:** `node --test tests/js/*.test.js` lulus (18 tes). Suite PHPUnit terarah lulus (22 tes, 317 asersi). Lint PHP dan `git diff --check` bersih, detektor Impeccable tanpa temuan. `npm run build -- --no-emptyOutDir` berhasil dengan peringatan lama `@import` di `resources/css/app.css:7`. Edge headless pada halaman lokal dengan bundle Vite dan clipboard simulasi mencatat `001234,005678,005678`: klik ganda pertama hanya menulis sekali, kegagalan kedua hanya menampilkan pesan pada kartu terkait, percobaan ulang berhasil dan kedua tombol kembali ke Salin. Clipboard sistem, tampilan halaman penuh dan perangkat seluler belum diuji. Tidak ada tautan tamu nyata yang dibuka.

### 3.7: Pengaturan section bersama

`InvitationTemplateData::make()` membaca relasi `settings` per undangan tanpa mengubah data. Gunakan nilai boolean. Nilai lama seperti `false`, `0`, `off` dan `no` dalam bentuk teks juga menonaktifkan bagian. Kunci yang tidak ada, kosong atau tidak dikenali mempertahankan aturan bawaan. Mengaktifkan bagian tidak menggantikan data yang belum tersedia.

| Kunci setting | Kunci `$sections` | Syarat tampil |
|---|---|---|
| `show_couple` | `couple` | Ada profil pasangan |
| `show_timeline` | `timeline` | Ada cerita |
| `show_events` | `events` | Ada acara |
| `show_countdown` | `heroCountdown`, `countdown` | Hero dan timer memerlukan acara; bagian hitung mundur terpisah juga memerlukan data pasangan |
| `show_gallery` | `gallery` | Ada galeri |
| `show_gift` | `gift` | Ada rekening sesuai 3.5 |
| `allow_rsvp`, `allow_wishes` | `rsvp`, `wishes` | Masing-masing tampil secara bawaan; aturan token tetap berlaku |
| `show_music` | `music` | Ada musik |

Cover (`home`), hero dan footer tetap tersedia. Menonaktifkan detail acara tidak menyembunyikan tanggal dan lokasi pada ringkasan. Kedua jalur menyaring tombol navigasi berdasarkan bagian yang tampil. Pengaturan ini mengatur tampilan, bukan otorisasi endpoint. Tidak ada form admin baru atau perubahan skema.

**Verifikasi 3.7:** Suite PHPUnit terarah lulus (23 tes, 387 asersi) dengan SQLite `:memory:` dan data sintetis. Jalur tamu alias hijau dan publik diuji dengan semua bagian opsional dimatikan lalu sebagian diaktifkan kembali, termasuk navigasi, timer dan audio. Regresi Minang Premium serta alias emas dan hijau tanpa pengaturan lulus. `node --test tests/js/*.test.js` lulus (18 tes). Lint PHP dan `git diff --check` bersih, detektor Impeccable tanpa temuan. `npm run build -- --no-emptyOutDir` berhasil dengan peringatan lama `@import` di `resources/css/app.css:7`. Pengujian memeriksa HTML hasil render, bukan tampilan browser atau klik navigasi. Tidak ada tautan tamu nyata yang dibuka.

### 3.8: Pengujian fungsi bersama

`InvitationTemplateAvailabilityTest::test_legacy_visits_rsvp_and_wishes_preserve_guest_state` menguji satu undangan alias emas lengkap dengan dua rekening. Tes memeriksa RSVP, kirim dan baca ucapan, jumlah suka, status saat dibuka kembali, statistik kunjungan dan jalur publik. Ketiga hasil render memuat satu pemutar, satu timer, satu form RSVP, satu papan ucapan dan dua tombol salin independen. Tes pengaturan section memakai alias hijau; regresi konten tetap mencakup Minang Premium langsung dan kedua alias.

**Verifikasi 3.8:** `php vendor/bin/phpunit --do-not-cache-result tests/Unit tests/Feature/InvitationTemplateResolverTest.php tests/Feature/InvitationTemplateDataTest.php tests/Feature/InvitationTemplateAvailabilityTest.php` lulus (23 tes, 415 asersi, SQLite `:memory:`). `node --test tests/js/*.test.js` lulus (18 tes). Lint PHP dan `git diff --check` bersih. `npm run build -- --no-emptyOutDir` berhasil dengan peringatan lama `@import` di `resources/css/app.css:7`.

Edge headless lulus 7/7 skenario pada HTML hasil render Laravel dengan bundle Vite lokal: tamu pertama, kunjungan ulang, publik, serta jalur tamu dan publik saat section opsional dinonaktifkan lalu sebagian diaktifkan lagi. Alpine dimulai sekali per halaman. Pada undangan lengkap, dua tampilan hitung mundur tetap sinkron saat musik dan salin rekening berjalan. Klik ganda pada kunjungan pertama menghasilkan satu POST per aksi RSVP, ucapan dan suka. Kunjungan ulang hanya memuat ucapan; halaman publik tidak meminta data tamu. Target tombol navigasi yang dirender tersedia.

Fixture Edge sementara memakai simulasi audio, clipboard dan `fetch`; endpoint Laravel diuji terpisah lewat PHPUnit. Tidak ada tautan tamu nyata yang dibuka. Pengujian ini tidak menilai pemutaran suara nyata, clipboard sistem, koneksi langsung browser ke server atau tata letak visual desktop dan ponsel.

## Phase 4: Penyempurnaan Minang Premium

**Hasil:** Minang Premium menjadi acuan teknis untuk template berikutnya tanpa mengubah identitas visualnya.

- [x] **4.1** Sesuaikan struktur dengan standar yang disepakati.
- [x] **4.2** Integrasikan komponen bersama.
- [x] **4.3** Pastikan konten pelanggan berasal dari data undangan.
- [x] **4.4** Tangani data kosong dan undangan tanpa foto.
- [x] **4.5** Periksa tampilan di ponsel dan desktop, termasuk nama mempelai yang panjang.
- [x] **4.6** Optimalkan CSS, JavaScript, dan aset.
- [x] **4.7** Uji alur undangan dari pembukaan hingga penutup. Penyempurnaan Kalender terverifikasi.

### 4.1: Struktur Minang Premium

`resources/views/templates/minang-premium/index.blade.php` mengatur urutan dan kondisi 12 section aktif. Seluruh 15 file alternatif tetap tersedia tanpa diaktifkan. Logika `invitationApp`, pembukaan, navigasi dan animasi saat menggulir berada di `public/themes/minang-premium/js/script.js` yang dimuat sekali dengan versi aset. Beranda pada navigasi mengarah ke hero setelah cover disembunyikan. Inisialisasi Alpine tetap di `resources/js/app.js`.

**Verifikasi 4.1:** Suite PHPUnit terarah lulus (24 tes, 447 asersi, SQLite `:memory:`), termasuk pemeriksaan lokasi aset dan regresi alias emas/hijau. Node lulus 18 tes. Lint PHP, `node --check`, `git diff --check` dan build `npm run build -- --no-emptyOutDir` berhasil. Peringatan lama `@import` di `resources/css/app.css:7` tetap ada. Detektor Impeccable tidak melaporkan temuan. Edge headless lulus 7/7 skenario hasil render ulang 3.8, termasuk pemeriksaan target beranda Minang. Audio, clipboard dan jaringan disimulasikan; tidak ada tautan tamu nyata yang dibuka.

**Catatan visual:** Perbandingan cover lokal 390 x 844 sebelum dan sesudah menunjukkan komposisi serupa, bukan bukti kesamaan piksel. Kedua cuplikan memperlihatkan sisi kanan terpotong dan gambar latar tidak termuat. Fixture membatasi aset eksternal. Periksa kembali dengan aset lengkap pada 4.4 dan 4.5 sebelum menyimpulkan kondisi perangkat nyata.

### 4.2: Integrasi komponen bersama

Minang Premium memakai `withMusic`, `countdown`, `rsvpForm`, `wishBoard`, `copyAccount` dan `x-front.countdown-box` dari Phase 3. Navigasi kini memakai satu daftar yang disaring oleh `$sections`, dengan label aksesibel dan satu tombol per tujuan aktif (Beranda, Mempelai, Acara, Galeri). Beranda tetap menuju hero. SVG, gaya, urutan, kebijakan musik dan perilaku gulir khusus tema dipertahankan tanpa menyeragamkan navigasi publik.

**Verifikasi 4.2:** Sebelum perbaikan, tes menemukan dua tombol Beranda pada tema langsung dan kedua alias. Setelah perbaikan, PHPUnit terarah lulus 24 tes, 461 asersi (SQLite `:memory:`), Node 18 tes, lint PHP/JS dan `git diff --check` berhasil. Build `npm run build -- --no-emptyOutDir` berhasil dengan peringatan lama `@import` di `resources/css/app.css:7`. Detektor Impeccable tidak melaporkan temuan.

Edge headless lulus 7/7 skenario dengan waktu nyata setelah pemeriksaan visibilitas saat transisi tidak konsisten pada waktu virtual. Empat halaman Minang juga diperiksa untuk urutan, label dan target klik sesuai section aktif. HTML sintetis hasil render Laravel memakai simulasi audio, clipboard dan jaringan. Cuplikan 390 x 844 menampilkan empat tombol berbeda; sisi kanan hero terpotong dan gambar tidak termuat dalam fixture terbatas. Periksa kembali pada 4.4 dan 4.5 dengan aset lengkap.

#### Penyempurnaan 4.2: Ikon undangan

Emoji bawaan pada acara, rekening, RSVP dan navigasi publik diganti dengan SVG `x-front.icon` berbasis `currentColor`. Status salin menggunakan teks `Disalin`. Navigasi Minang tetap menggunakan SVG khusus tema.

**Verifikasi tambahan:** PHPUnit terarah lulus 24 tes, 480 asersi (SQLite `:memory:`), termasuk render sintetis tamu dan publik tanpa emoji bawaan serta pengiriman dan pembacaan ulang emoji dalam ucapan. Node lulus 18 tes, build Vite dengan `--no-emptyOutDir` berhasil dengan peringatan lama `@import`, detektor Impeccable tanpa temuan. Edge headless waktu nyata lulus 7/7 skenario, termasuk label dan SVG navigasi serta pemilihan kedua opsi RSVP. Cuplikan ikon diperiksa terpisah dari tata letak halaman. Audio, clipboard dan jaringan disimulasikan.

### 4.3: Konten pelanggan Minang Premium

Judul tab memakai judul undangan, dengan nama pasangan sebagai cadangan. Sampul, hitung mundur dan penutup memakai nama panggilan atau nama lengkap. Hero memakai kutipan pasangan sebagai teks; hanya kutipan bawaan yang diberi atribusi QS. Ar-Rum: 21. Salam, doa umum dan ornamen tetap bagian desain.

Sampul dan hero memakai `couple.cover_image`, lalu foto `is_cover` yang terlihat jika galeri aktif. Galeri Minang hanya menampilkan foto `is_visible`, termasuk saat diperbesar dengan URL yang sama. Tidak ada lagi foto stok pengganti di Blade aktif Minang. URL yang sudah tersimpan pada data pelanggan tetap dipakai. Jalur publik tanpa token dan form admin tidak diubah.

**Verifikasi 4.3:** PHPUnit terarah lulus 25 tes, 537 asersi (SQLite `:memory:`), termasuk kedua alias, nama orang tua, kutipan, alamat, tautan peta, foto lokal dan URL eksternal, foto tersembunyi serta galeri nonaktif. Node lulus 18 tes. Lint PHP, `git diff --check` dan build `npm run build -- --no-emptyOutDir` berhasil; peringatan lama `@import` tetap ada. Impeccable tanpa temuan. Edge headless lulus 7/7 skenario sintetis, termasuk kutipan, URL sampul dan klik pembesaran galeri. Audio, clipboard dan jaringan disimulasikan. Ketersediaan berkas asli dan tampilan tanpa foto belum diverifikasi menyeluruh (4.4 dan 4.5).

### 4.4: Data kosong dan undangan tanpa foto

Sampul dan hero Minang memakai motif songket marun dan emas di balik foto. Label orang tua, tanggal dan lokasi cerita, detail alamat serta tombol Peta hanya dirender bila datanya terisi. Foto galeri tanpa path diabaikan. Jika gambar gagal dimuat, skrip tema melepas gambar atau bingkainya tanpa menghapus teks profil, cerita atau rekening. Jika semua foto galeri gagal, bagian galeri dan tombol navigasinya ikut dilepas.

**Verifikasi 4.4:** Tes awal mereproduksi HTTP 500 pada cerita tanpa tanggal. Setelah perbaikan, PHPUnit terarah lulus 26 tes, 562 asersi (SQLite `:memory:`); Node 18/18; lint PHP, pemeriksaan sintaks JS, `git diff --check` dan build `npm run build -- --no-emptyOutDir` berhasil. Peringatan lama `@import` dan normalisasi CRLF tetap ada. Impeccable tanpa temuan.

Edge headless lulus 10/10 skenario, termasuk undangan minimal, cerita tanpa tanggal dan foto, serta kegagalan gambar. Fixture menggunakan SVG lokal untuk gambar valid, memblokir sumber eksternal dan menyimulasikan audio, jaringan serta clipboard. Sampul dan hero tanpa foto diperiksa pada 600 x 800. Belum menguji QR rusak secara khusus, perangkat nyata atau seluruh ukuran layar. Pemeriksaan responsif tetap 4.5. Jalur publik tanpa token terpisah masih memanggil `format()` tanpa pengecekan tanggal cerita; tidak diubah dalam task Minang ini.

### 4.5: Tampilan responsif dan nama panjang

Pada viewport aktual 390 x 844, pemotongan sisi kanan tidak muncul dengan nama pendek, tetapi nama panjang pada sampul membutuhkan hingga 424 px di ruang 342 px. Pada 320 px hitung mundur memperlebar halaman menjadi 334 px. Navigasi menutupi 18 px tombol penutup. Minang kini membungkus nama tanpa memotong isi, menyesuaikan kedua hitung mundur, memperjelas label, memperbesar area sentuh dan memberi ruang di bawah tombol penutup. Tombol salin dapat turun ke baris berikutnya. Cerita satu kolom di ponsel dan tetap bergantian mulai 768 px.

**Verifikasi 4.5:** Edge headless melalui CDP, 64/64 pengukuran (320 x 568, 375 x 667, 390 x 844, 430 x 932, 844 x 390, 768 x 1024, 1024 x 768, 1440 x 900; nama pendek/panjang; dengan/tanpa foto; sampul/isi). Tidak ada overflow horizontal halaman atau teks terukur. Pada 390 px lebar kartu cerita berubah dari 180 ke 310 px dan jarak tombol penutup ke navigasi menjadi 26 px di akhir halaman. Sampul panjang dapat digulir vertikal. Cuplikan diperiksa pada 390 dan 1440 px. Data sintetis, nama panjang disimulasikan pada DOM; gambar memakai SVG lokal, font eksternal diblokir, audio, jaringan dan clipboard disimulasikan. Bukan pengujian perangkat fisik atau foto produksi.

Regresi Edge 10/10, PHPUnit terarah 26/26 (562 asersi, SQLite `:memory:`), Node 18/18, lint PHP dan JS fixture, build `npm run build -- --no-emptyOutDir` dan `git diff --check` berhasil. Impeccable tanpa temuan. Peringatan lama `@import` dan CRLF tetap ada. Jalur publik dan komponen bersama tidak diubah.

### 4.6: Optimasi aset Minang Premium

CSS tema tanpa aturan yang tidak dipakai dan URL contoh lama. Font aktif tetap melalui CSS Vite tanpa stylesheet Google Fonts kedua. Sampul diberi prioritas tinggi, foto profil, cerita, galeri dan QR memakai pemuatan tertunda serta decoding asinkron. Audio memakai `preload="none"` dan tetap diputar setelah pembukaan. Listener scroll aktif setelah pembukaan. Satu IntersectionObserver menggantikan tiga pada undangan lengkap dan berhenti mengamati tiap section setelah muncul. Hook `data-scroll-target` dan `data-loading` yang tidak dipakai Blade dihapus dari JS tema.

**Verifikasi 4.6:** CSS 4.727 menjadi 3.390 byte, JS 3.791 menjadi 3.268 byte. Gabungan 8.518 menjadi 6.658 byte (-21,84%); simulasi gzip per file 3.106 menjadi 2.544 byte (-18,09%). Hash bundle bersama tetap. PHPUnit terarah 26/26 (577 asersi, SQLite `:memory:`), Node 18/18, lint PHP/JS, `npm run build -- --no-emptyOutDir` dan `git diff --check` berhasil. Impeccable tanpa temuan. Peringatan lama `@import` dan CRLF tetap ada.

Edge headless 10/10 skenario termasuk prioritas sampul, empat gambar lazy yang berhasil dimuat setelah scroll, kemunculan cerita/acara dan pembersihan gambar gagal. Layout 64/64 pada delapan viewport; cuplikan sampul, cerita dan galeri 390 px diperiksa. HTML sintetis dengan SVG lokal, font eksternal diblokir, audio, jaringan dan clipboard disimulasikan. Bukan pengukuran waktu muat produksi, transfer foto asli, QR atau audio nyata.

### 4.7: Pengujian alur tamu

Edge mereproduksi kegagalan tombol Kembali ke Atas pada 390 x 844. Footer memanggil `scrollTop()` yang tidak tersedia. Kini tombol memakai `scrollToSection('home')` seperti Beranda. Klik dari footer kembali ke hero tanpa menampilkan ulang sampul. Tes memeriksa tombol footer terpisah dari keunikan tombol navigasi pada Minang dan kedua alias lama.

**Verifikasi 4.7:** Edge headless 10/10 skenario pada 390 x 844 dan 10/10 pada 1440 x 900 (tamu dan kontrol publik). Cakupan termasuk loading, nama tamu, pembukaan, musik, countdown, cerita, acara, URL peta, navigasi, galeri dan lightbox, salin rekening, gambar QR termuat/gagal, RSVP, kunjungan ulang, ucapan, suka, data minimal dan penutup. Saat QR gagal, rekening dan tombol salin tetap ada. Layout 64/64 pada delapan viewport. PHPUnit terarah 26/26, 581 asersi (SQLite `:memory:`), termasuk persistensi RSVP, ucapan dan statistik. Node 18/18, lint PHP/JS, build `npm run build -- --no-emptyOutDir` dan `git diff --check` berhasil. Impeccable tanpa temuan. Peringatan lama `@import` dan CRLF tetap ada.

**Temuan dan batas:** Tombol Kalender semula belum memiliki aksi dan ditangani dalam penyempurnaan di bawah. Peta diperiksa melalui URL dan target, tanpa mengunjungi layanan eksternal. Edge memakai HTML sintetis, SVG lokal (termasuk simulasi QR), font eksternal diblokir serta mock jaringan, audio dan clipboard. Tidak menguji transaksi, pemindaian QR, perangkat fisik atau koneksi browser langsung ke Laravel. Minang menjadi acuan teknis, bukan pernyataan siap produksi.

### Penyempurnaan 4.7: Kalender per acara

Tombol Kalender Minang membuka pilihan Google Calendar dan unduhan `.ics`. `App\View\EventCalendar` menyiapkan kedua format dari nama, lokasi, detail alamat, tautan peta bila tersedia dan waktu lokal acara yang dikonversi ke UTC. Tidak menyertakan nama atau token tamu. Jika jam selesai kosong atau sama dengan jam mulai, panel menjelaskan estimasi satu jam. Jam selesai lebih awal berarti hari berikutnya. Tidak ada perubahan database atau jalur publik.

**Verifikasi:** PHPUnit terarah 27/27 (704 asersi, SQLite `:memory:`), termasuk zona Jakarta/Makassar, lintas tengah malam, teks UTF-8 panjang, karakter khusus, kedua alias dan section nonaktif. Node 18/18, Edge 10/10 pada 390 x 844 dan 10/10 pada 1440 x 900, layout 64/64. Kedua panel diuji termasuk Escape dan fokus. Unduhan acara pertama di dua viewport tersimpan dan identik dengan data ekspor (318 byte pada fixture). URL Google diperiksa tanpa membuka akun; impor aplikasi kalender dan perangkat fisik belum diuji. Lint PHP/JS, build `npm run build -- --no-emptyOutDir` dan `git diff --check` berhasil, Impeccable tanpa temuan. Peringatan lama `@import` dan CRLF tetap ada.

## Phase 5: Template Elegant White

**Hasil:** Data undangan yang sama dapat ditampilkan dalam dua desain berbeda. Tinjau satu section per task sebelum melanjutkan.

- [x] **5.1** Tentukan konsep dan referensi desain.
- [x] **5.2** Tentukan warna, tipografi, dan aset.
- [ ] **5.3** Buat struktur folder dan layout utama.
- [ ] **5.4** Buat section Cover.
- [ ] **5.5** Buat section Hero.
- [ ] **5.6** Buat section Quote.
- [ ] **5.7** Buat section Couple.
- [ ] **5.8** Buat section Countdown.
- [ ] **5.9** Buat section Event.
- [ ] **5.10** Buat section Love Story.
- [ ] **5.11** Buat section Gallery.
- [ ] **5.12** Buat section Wedding Gift.
- [ ] **5.13** Buat bagian RSVP dan Wishes.
- [ ] **5.14** Buat bagian Closing dan Footer.
- [ ] **5.15** Tambahkan animasi dan transisi.
- [ ] **5.16** Daftarkan template ke database.
- [ ] **5.17** Uji pergantian oleh admin antara Elegant White dan Minang Premium. Pastikan data dan pengaturan section tetap sama.

### 5.1: Konsep dan referensi Elegant White

**Prioritas terkonfirmasi:** Setelah sampul dibuka, tamu melihat nama pasangan, tanggal dan lokasi acara utama sebelum foto atau cerita. Tamu dapat langsung menuju **Detail Acara** dan **RSVP** bila masing-masing bagian aktif, tanpa harus menggulir seluruh undangan.

**Rekomendasi konsep: Elegant White, The Wedding Letter.** Undangan terasa seperti surat pernikahan pribadi. Monogram dari inisial pasangan membuka surat dan muncul kembali sebagai tanda tangan di penutup. Kesan klasik, intim dan tenang dibangun lewat ruang antarbagian, ilustrasi botani halus dan alur baca editorial. Minang Premium tetap menjadi acuan teknis dengan identitas songket, Rumah Gadang dan marun-emasnya sendiri. Pembeda Elegant White terletak pada susunan surat, lembar jadwal, bab cerita dan album, bukan sekadar mengganti warna Minang.

#### Referensi dan penerapannya

- [Paperless Post, Wedding Invitations](https://www.paperlesspost.com/cards/category/wedding-invitations): katalog menyebut monogram, ilustrasi botani, pilihan tanpa foto, amplop dan blok jadwal. Untuk arah *Fine Art Wedding Stationery* dan *Botanical Illustration*, gunakan gagasan surat berinisial dengan pemisah tipis. Untuk *Modern Classic Wedding*, kelompokkan nama, waktu, tempat dan cara merespons agar mudah dipindai.
- [The Lane](https://thelane.com/): ringkasan *Cloud Dancer* membahas tekstur dan bentuk, sedangkan ulasan singkat *Mango Studios* mengaitkan fotografi editorial dengan dokumentasi. Untuk *Editorial Wedding Photography*, susun foto dan narasi mengikuti momen, jumlah serta orientasi gambar, bukan pola masonry tetap.

Peninjauan terbatas pada teks halaman dan ringkasan, bukan audit visual atau interaksi situs. [Minted, Letterpress Wedding Invitations](https://www.minted.com/letterpress-wedding-invitations) tidak dapat diperiksa (HTTP 403). Referensi hanya untuk inspirasi, bukan sumber desain atau aset untuk disalin.

#### Alur tamu yang diusulkan

| Bagian | Isi dan kondisi |
|---|---|
| Sampul dan hero | Sapaan, nama tamu, nama pasangan, tanggal bila tersedia dan tombol Buka Undangan. Setelah dibuka, tampilkan ringkasan utama dan pintasan sebelum foto. Jika data pasangan kosong, gunakan judul undangan dan lewati monogram. |
| Kutipan dan pasangan | Kutipan pelanggan sebagai pembuka buku. Lewati bila kosong, tanpa kutipan agama bawaan atau asumsi adanya `$sections['quote']`. Profil berselang dengan nama lengkap utuh, orang tua dan foto bila tersedia. |
| Hitung mundur dan acara | Angka terbaca dalam satu rangkaian. Lembar jadwal memisahkan waktu dan tempat setiap acara. Peta hanya jika URL terisi. Gunakan `EventCalendar::make()` per acara untuk Google Calendar, unduhan `.ics` dan keterangan durasi bila `estimated`. |
| Cerita dan galeri | Tiap cerita menjadi satu bab dengan tanggal, lokasi dan foto opsional. Album mendukung pembesaran foto. Tanpa foto, nama, monogram bila tersedia dan botani membentuk komposisi utuh tanpa foto stok atau bingkai kosong. |
| Hadiah | Rekening dari `$weddingGifts`, salin per rekening dan QR hanya dari `$giftsWithQr`. Jika QR gagal dimuat, nomor dan aksi salin tetap tersedia. |
| RSVP dan ucapan | Kartu konfirmasi mempertahankan status jawaban saat kunjungan ulang. Buku tamu mendukung ucapan, suka dan percobaan ulang. Pertahankan aturan token serta emoji tulisan tamu. |
| Penutup dan navigasi | Terima kasih, nama dan tanda tangan bila tersedia. Kembali ke atas menuju hero, bukan membuka ulang sampul. Navigasi ringkas memakai SVG berlabel dan hanya menuju bagian yang tampil. |

#### Batas implementasi berikutnya

- Rencana slug `elegant-white` memakai `templates.elegant-white.index`, terpisah dari `classic-white`. Gunakan data bersama sesuai 2.4 dan 3.7 serta [konteks produk](../PRODUCT.md). Jangan menyalin logika bisnis atau tata letak Minang.
- `$mainEvent` mengutamakan `is_main`, lalu acara pertama. Jika `events` mati, pertahankan ringkasan yang tersedia tetapi hilangkan pintasan acara. Pintasan RSVP mengikuti `rsvp` secara terpisah. Tanpa acara, jangan buat tanggal, tempat atau timer pengganti.
- Ikuti `$sections` termasuk `timeline` untuk cerita dan `countdown` untuk bagian hitung mundur terpisah. `gallery` belum menjamin foto layak tampil. Gunakan hanya foto pelanggan yang terlihat, bertipe `photo` dan memiliki path. Jika tidak ada yang berhasil dimuat, hilangkan album dan tautannya, bukan narasi.
- Gunakan `$invitationConfig` untuk identitas undangan, tamu dan waktu target. Pakai kembali `withMusic`, `countdown`, `rsvpForm`, `wishBoard` dan `copyAccount` dengan satu inisialisasi Alpine. Musik opsional tidak boleh menghambat pembukaan.
- Hindari tumpukan kartu, gradasi dominan, efek cahaya berlebihan dan animasi terus-menerus. Jaga keterbacaan nama panjang, fokus keyboard, preferensi pengurangan gerak dan performa ponsel. Gunakan ikon tema, bukan emoji antarmuka.

**Lingkup:** Rekomendasi untuk tampilan tamu, bukan persetujuan visual final. Warna, tipografi dan aset menunggu 5.2. Tidak ada implementasi template, perubahan admin, database, atau identitas Minang Premium.

**Verifikasi 5.1:** `PRODUCT.md` diperiksa terhadap skema Impeccable versi 1 untuk `web`. Alur di atas dicocokkan dengan `InvitationTemplateData`, `InvitationTemplateResolver`, `EventCalendar` dan registrasi lima modul di `resources/js/app.js`. Kedua dokumen dibaca ulang, checklist dihitung dan `git diff --check` tidak menemukan kesalahan spasi. Pemeriksaan hanya mencakup dokumentasi dan kontrak yang ada, bukan pengujian tampilan atau fungsi Elegant White.

### 5.2: Warna, tipografi dan aset Elegant White

**Keputusan desain:** Untuk *The Wedding Letter*, gunakan lembar putih `#FFFFFF` di atas latar kertas hangat `#FAF8F4`. Nama pasangan menjadi pusat perhatian, bukan hiasan. Tanggal dan lokasi berada di bidang polos, bukan di atas foto. Kesan surat datang dari inisial, tata letak dan garis tipis, tanpa tekstur gambar atau efek kilau. Ini palet dasar `elegant-white`, bukan implementasi varian 12.4.

#### Palet dasar

| Peran | Warna | Kontras pada putih | Kontras pada kertas |
|---|---|---:|---:|
| Tinta utama: nama, jadwal, lokasi dan isi | `#282621` | 15,11:1 | 14,25:1 |
| Tinta sekunder: keterangan dan label | `#635E57` | 6,42:1 | 6,06:1 |
| Perunggu: monogram, tautan dan aksi utama | `#75532E` | 6,92:1 | 6,53:1 |
| Perunggu gelap: aksi saat disorot atau ditekan | `#553919` | 10,58:1 | 9,97:1 |
| Konfirmasi berhasil | `#345E4A` | 7,38:1 | 6,96:1 |
| Kesalahan dan validasi | `#933F38` | 6,98:1 | 6,58:1 |
| Batas input dan kontrol | `#887F74` | 3,94:1 | 3,71:1 |
| Garis dekoratif saja | `#D9D1C5` | 1,51:1 | 1,43:1 |

Gunakan teks putih pada tombol perunggu, garis bawah untuk tautan dan pesan teks untuk status. Fokus keyboard memakai garis perunggu gelap dengan sela putih agar tetap terlihat pada tombol berisi warna. Jangan memakai garis dekoratif sebagai satu-satunya penanda kontrol atau pemisah informasi penting.

#### Tipografi

- **Cormorant Garamond 600** untuk monogram, nama pasangan dan judul bagian. Bentuk serif membedakan surat dari tulisan sambung Minang. Nama utama 36-72 px, judul 28-40 px, tinggi baris 1,15. Biarkan nama panjang membungkus tanpa elipsis. Cadangan: `Georgia, serif`.
- **Poppins 400/500/600** untuk isi, nama tamu, jadwal, angka hitung mundur, tombol dan formulir. Isi dan input 16 px, keterangan 14 px, tanggal dan lokasi 18-22 px. Tinggi baris isi 1,6. Cadangan: `system-ui, sans-serif`. Utamakan keterbacaan jadwal meski font utama gagal dimuat.
- Gunakan Poppins yang sudah diminta `resources/css/app.css` tanpa impor kedua. Saat implementasi, muat hanya Cormorant Garamond normal 600 tambahan melalui Google Fonts dengan `display=swap` khusus tema ini. Jangan ubah font global atau aset Minang.

#### Inventaris aset

| Aset | Keputusan dan sumber |
|---|---|
| Monogram | Susun dua inisial sebagai teks dinamis dengan tanda `&` pada sampul dan penutup. Ambil huruf awal nama panggilan, lalu nama lengkap sebagai cadangan, dengan dukungan Unicode. Jika salah satu inisial tidak tersedia, lewati monogram. Nama lengkap tetap berupa teks tersendiri. |
| Botani | Rancang satu SVG orisinal berupa ranting dengan tiga pasang daun meruncing di `public/themes/elegant-white/images/sprig.svg`. Gunakan sebagai aksen sudut surat dan pemisah di penutup, bukan latar berulang. Dekorasi tidak dibacakan pembaca layar. Tanpa foto, pertahankan ruang untuk nama dan jadwal, bukan bingkai kosong. |
| Ikon | Gunakan `x-front.icon` untuk simbol yang tersedia, misalnya `mail`, `calendar`, `heart` dan `image`. Ikuti `viewBox` 24 x 24, goresan 1,8 dan `currentColor` untuk SVG tambahan. Ukuran tampilan 20-24 px, target sentuh minimal 44 x 44 px. Beri nama aksesibel pada kontrol. Tidak ada emoji bawaan; tulisan pelanggan dan tamu tetap utuh. |
| Foto, QR dan audio | Hanya dari data undangan sesuai 5.1. Sesuaikan album dengan orientasi foto. Tunda pemuatan media di luar layar dan jangan unduh audio sebelum dibutuhkan. Tidak perlu foto stok, QR contoh, musik bawaan atau ornamen Minang. |

**Verifikasi 5.2:** Perhitungan luminans relatif sRGB dengan Node mencakup 16 pasangan warna solid pada tabel. Seluruh warna teks mencapai minimal 6,06:1 (target 4,5:1), batas kontrol minimal 3,71:1 (target 3:1). Garis dekoratif tidak memenuhi ambang kontrol. [Metadata Google Fonts](https://github.com/google/fonts/blob/main/ofl/cormorantgaramond/METADATA.pb) mencantumkan lisensi OFL, dukungan Latin dan rentang bobot 300-700. Bobot Poppins dan atribut SVG diperiksa di `resources/css/app.css` dan `resources/views/components/front/icon.blade.php`. Pemeriksaan ini untuk spesifikasi, bukan hasil render. Belum membuat aset, memuat font baru di browser atau mengubah aplikasi.

## Phase 6: Sistem pratinjau

**Hasil:** Pengunjung dapat membandingkan demo dengan data contoh. Pratinjau pribadi hanya menampilkan template yang ditetapkan admin. Akses pelanggan dibuka setelah pemeriksaan hak akses Phase 8 dan 9 tersedia.

- [ ] **6.1** Tentukan alur demo publik dan pratinjau pribadi.
- [ ] **6.2** Siapkan data contoh yang sama untuk semua demo.
- [ ] **6.3** Buat route demo, misalnya `/demo/minang-premium` dan `/demo/elegant-white`.
- [ ] **6.4** Buat controller pratinjau.
- [ ] **6.5** Buat pratinjau pribadi yang hanya dapat diakses oleh pengguna yang berhak.
- [ ] **6.6** Pisahkan aksi demo publik menuju pilihan layanan dari pratinjau pribadi tanpa tombol ganti tema.
- [ ] **6.7** Pastikan pratinjau tidak mengubah undangan aktif, statistik tamu, RSVP, atau ucapan asli.

## Phase 7: Katalog publik dan pilihan layanan

**Hasil:** Pelanggan dapat membandingkan desain dan layanan sebelum mengirim pesanan ke admin. Katalog tidak mengubah tema undangan.

- [ ] **7.1** Rancang tampilan dan alur penggunaan katalog.
- [ ] **7.2** Siapkan gambar pratinjau setiap template.
- [ ] **7.3** Buat halaman katalog untuk tema aktif yang tersedia.
- [ ] **7.4** Tambahkan kategori tema.
- [ ] **7.5** Tambahkan filter dan pencarian.
- [ ] **7.6** Hubungkan tombol **Lihat Demo** dengan demo template.
- [ ] **7.7** Tampilkan perbandingan Buat Sendiri dan Terima Beres beserta harga dan fitur untuk tema pilihan.
- [ ] **7.8** Hubungkan **Pesan Tema** ke WhatsApp admin dengan nama, kode tema, dan layanan.
- [ ] **7.9** Uji alur katalog sampai pesan WhatsApp untuk kedua layanan tanpa membuat akun atau mengubah undangan.

## Phase 8: Akun dan hak akses pelanggan

**Hasil:** Admin menyediakan akses melalui satu sistem login. Pelanggan hanya dapat mengakses undangan miliknya.

- [ ] **8.1** Petakan izin `super_admin`, `admin`, `editor`, dan `customer` serta cakupan pesanan admin.
- [ ] **8.2** Tambahkan role `customer` dan pembuatan akun oleh admin tanpa mengubah role lama.
- [ ] **8.3** Siapkan aktivasi lewat tautan dan pemulihan kata sandi. Nonaktifkan registrasi publik setelah alur admin siap.
- [ ] **8.4** Pisahkan pemilik undangan dari admin pengelola dan terapkan pemeriksaan kepemilikan di server.
- [ ] **8.5** Uji akses akun aktif, nonaktif, pemilik, bukan pemilik, dan admin sesuai cakupan.

## Phase 9: Aturan Buat Sendiri dan Terima Beres

**Hasil:** Izin mengikuti layanan setiap undangan, bukan satu pengaturan untuk seluruh akun.

- [ ] **9.1** Rancang dan minta persetujuan migrasi `service_type`, termasuk pemetaan pesanan lama dan kebutuhan `managed_by`.
- [ ] **9.2** Terapkan penyimpanan layanan per undangan dan pertahankan pemilik, template serta URL lama.
- [ ] **9.3** Batasi pembuatan undangan, perubahan template, layanan dan ketentuan pesanan pada admin berwenang di server.
- [ ] **9.4** Terapkan izin edit konten dan publikasi sesuai layanan, status pembayaran, masa aktif dan batas paket.
- [ ] **9.5** Uji kedua layanan pada satu akun, termasuk pembatasan perubahan tema dan akses pratinjau pribadi.

## Phase 10: Dashboard pelanggan

**Hasil:** Satu dashboard menyesuaikan menu dan aksi dengan undangan yang dipilih.

- [ ] **10.1** Rancang ringkasan pesanan, pemilihan undangan milik sendiri, status, masa aktif dan template terkunci.
- [ ] **10.2** Sediakan editor konten, progres kelengkapan, pratinjau dan publikasi untuk Buat Sendiri.
- [ ] **10.3** Sediakan pratinjau, permintaan revisi dan persetujuan untuk Terima Beres tanpa editor konten.
- [ ] **10.4** Sediakan daftar tamu, distribusi tautan, RSVP, ucapan, statistik dan kontak admin pada kedua layanan.
- [ ] **10.5** Uji dashboard ponsel dan desktop, termasuk perpindahan antarundangan dengan layanan berbeda.

## Phase 11: Pengelolaan pesanan admin

**Hasil:** Admin dapat memproses pesanan WhatsApp sampai aktivasi dan publikasi tanpa checkout otomatis.

- [ ] **11.1** Rancang form pesanan untuk akun baru atau lama, pilihan tema, layanan, harga, masa aktif dan kuota.
- [ ] **11.2** Validasi ketersediaan tema, hak paket gratis atau premium, dan konfirmasi pembayaran sebelum memberikan akses.
- [ ] **11.3** Hubungkan undangan dengan akun pelanggan, tetapkan tema dan layanan, lalu kirim akses yang sesuai.
- [ ] **11.4** Kelola bahan, revisi, persetujuan dan publikasi Terima Beres. Dukung bantuan admin bagi pelanggan tanpa login.
- [ ] **11.5** Uji kedua alur pesanan sampai distribusi, termasuk permintaan perubahan tema melalui admin tanpa kehilangan data.

## Phase 12: Variasi warna

**Hasil:** Dua template menyediakan delapan pilihan visual tanpa menggandakan folder template.

- [ ] **12.1** Audit penggunaan variabel CSS.
- [ ] **12.2** Tentukan cara menyimpan variasi warna per template dan pilihan per undangan.
- [ ] **12.3** Buat variasi Minang Premium: Maroon Gold, Emerald Gold, Navy Gold, Black Gold.
- [ ] **12.4** Buat variasi Elegant White: Ivory Champagne, White Silver, Cream Brown, White Sage.
- [ ] **12.5** Batasi pilihan varian pada tema yang ditetapkan. Buat Sendiri mengikuti izin paket, Terima Beres melalui admin.
- [ ] **12.6** Tampilkan perubahan warna dalam pratinjau langsung.
- [ ] **12.7** Uji keterbacaan, izin penyimpanan, dan warna bawaan jika varian tidak cocok setelah admin mengganti tema.

## Phase 13: Penambahan template

**Hasil:** Koleksi tema bertambah secara bertahap. Sebelum mengerjakan setiap template, pecah menjadi subtask seperti Phase 5 dan minta persetujuan per subtask.

- [ ] **13.1** Royal Black (Luxury)
- [ ] **13.2** Botanical Garden (Floral)
- [ ] **13.3** Modern Minimalist (Modern)
- [ ] **13.4** Blush Romance (Romantic)
- [ ] **13.5** Jawa Klasik (Adat)
- [ ] **13.6** Sunda Siger (Adat)
- [ ] **13.7** Islamic Gold (Islami)
- [ ] **13.8** Islamic Tanpa Foto (Islami)

## Format laporan per task

```text
Task dan nama       :
Status              :
File dibuat         :
File diubah         :
File dihapus        :
Perubahan / temuan  :
Alasan              :
Dampak pada sistem  :
Hasil pemeriksaan   :
Cara cek manual     :
Kendala / catatan   :
Task berikutnya     : (menunggu persetujuan)
```
