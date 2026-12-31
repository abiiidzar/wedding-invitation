# Roadmap Multi-Template Wedding Invitation

**Status:** Phase 1–12, LP.1, DEMO.1 dan AN.1–AN.12 selesai. Total: 122/130 task (93,85%), tersisa 8. Fase animasi AN 12/12. Phase 13 (0/8) belum dimulai. Setiap task dan subtask memerlukan persetujuan tersendiri.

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
- [x] **5.3** Buat struktur folder dan layout utama.
- [x] **5.4** Buat section Cover.
- [x] **5.5** Buat section Hero.
- [x] **5.6** Buat section Quote.
- [x] **5.7** Buat section Couple.
- [x] **5.8** Buat section Countdown.
- [x] **5.9** Buat section Event.
- [x] **5.10** Buat section Love Story.
- [x] **5.11** Buat section Gallery.
- [x] **5.12** Buat section Wedding Gift.
- [x] **5.13** Buat bagian RSVP dan Wishes.
- [x] **5.14** Buat bagian Closing dan Footer.
- [x] **5.15** Tambahkan animasi dan transisi.
- [x] **5.16** Daftarkan template ke database.
- [x] **5.17** Uji pergantian oleh admin antara Elegant White dan Minang Premium. Pastikan data dan pengaturan section tetap sama.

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

### 5.3: Struktur dan layout utama Elegant White

`resources/views/templates/elegant-white/index.blade.php` menyediakan lembar responsif dengan judul undangan, Vite, CSRF dan `withMusic` dari `$invitationConfig`. `sections/music-player.blade.php` hanya dimuat saat `$sections['music']` aktif. Audio tidak diputar otomatis dan memakai `preload="none"`. Kontrol putar/jeda memakai modul bersama. Skrip tema mendaftarkan `letterMusic` saat `alpine:init` untuk menangani status tunggu dan kegagalan tanpa memulai Alpine lagi.

`public/themes/elegant-white/` berisi CSS dan JS berversi berdasarkan isi serta direktori `images/` untuk aset berikutnya. Palet 5.2 dan font tambahan Cormorant Garamond 600 hanya dimuat pada template ini. Resolver menemukan `templates.elegant-white.index` secara langsung. Tidak ada perubahan pada `classic-white`, Minang Premium, jalur publik atau database. Cover dan Hero belum dibuat; pendaftaran tema tetap 5.16.

**Verifikasi 5.3:** PHPUnit terarah 28/28 (721 asersi), termasuk struktur, resolver, render minimal, judul ter-escape, aset berversi, konfigurasi tamu, musik aktif/nonaktif dan regresi Minang. Node 18/18. Lint PHP, `node --check`, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil. Hash bundle tidak berubah; peringatan lama urutan `@import` di `resources/css/app.css:7` tetap ada. Detektor Impeccable tanpa temuan.

Edge headless melalui CDP lulus 6/6 skenario: 320 x 568, 390 x 844 dan 1440 x 900, masing-masing tanpa dan dengan musik. Judul panjang tidak menyebabkan gulir horizontal, Alpine dimulai sekali, tombol audio minimal 44 px tinggi, kegagalan putar, percobaan ulang dan jeda diperiksa. Fixture sementara di `Temp/kilo` memakai HTML Laravel sintetis dan bundle lokal. Status error audio ikut disimulasikan karena kebijakan jaringan fixture memblokir URL contoh. Font eksternal, suara nyata, perangkat fisik dan koneksi langsung ke server belum diuji.

### 5.4: Sampul Elegant White

`sections/cover.blade.php` menampilkan monogram Unicode di antara dua ranting `images/sprig.svg` berversi, nama panggilan atau nama lengkap, tanggal acara utama dalam Bahasa Indonesia bila ada, dan sapaan tamu. Bila nama pasangan tidak lengkap, tampilkan judul tanpa monogram. Foto khusus sampul didahulukan, lalu foto sampul galeri yang aktif, terlihat dan memiliki path. Tanpa foto atau saat gambar gagal dimuat, lembar surat berdiri sendiri tanpa bingkai kosong. Foto berada di atas surat pada layar kecil dan di sebelah kiri mulai 896 px.

Tombol Buka Undangan memakai SVG `mail`. State `letterInvitation` menggantikan `letterMusic` agar sampul dan pemutar dapat mengakses audio yang sama. Pembukaan hanya sekali, memindahkan fokus ke awal isi dan mencoba memutar musik setelah klik tanpa menunggu audio. Kegagalan tidak menghalangi akses dan dapat dicoba ulang. Isi masih berupa layout 5.3, bukan Hero 5.5. Tidak ada perubahan database atau Minang Premium.

**Verifikasi 5.4:** PHPUnit terarah 29/29 (734 asersi), Node 18/18, lint PHP/JS, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil. Hash bundle tetap, peringatan lama `@import` masih ada. Detektor Impeccable tanpa temuan. Edge headless CDP lulus 20/20 (320 x 568, 390 x 844, 844 x 390, 1024 x 768, 1440 x 900; data minimal, tanpa foto, foto simulasi dan gambar rusak dengan nama panjang). Tidak ada overflow horizontal halaman terukur. Pemeriksaan meliputi satu inisialisasi Alpine, tinggi tombol minimal 44 px, klik ganda, fokus, putar, gagal, coba ulang dan jeda. Cuplikan 390 dan 1024 px diperiksa. Fixture lokal sintetis memakai SVG pengganti foto dan simulasi audio; font eksternal diblokir. Bukan pengujian foto, suara atau perangkat fisik sebenarnya.

### 5.5: Hero Elegant White

`sections/hero.blade.php` menggantikan judul sementara setelah sampul dibuka. Nama pasangan atau judul undangan, pemisah botani, tanggal dan lokasi `$mainEvent` mendahului foto. Ringkasan tetap tersedia jika detail acara dinonaktifkan. Indeks menyiapkan tanggal, ranting dan sumber foto yang sama untuk Cover dan Hero. Foto Hero mempertahankan rasio asli, dimuat tertunda dan dilepas bila rusak. Data kosong tidak menghasilkan jadwal atau foto pengganti.

Pintasan Detail Acara dan RSVP mengikuti `$sections` masing-masing. Setelah pembukaan, `letterInvitation` memeriksa keberadaan dan tata letak target di dalam isi. Tanpa `#events` dan `#rsvp`, tidak ada tautan aktif. Gunakan ID tersebut pada 5.9 dan 5.13, lalu uji ulang dengan section sebenarnya. Gulir halus global semula menyisakan offset 32-106 px dalam delapan skenario. Elegant White kini membuka isi tanpa gulir halus dan hanya mengaktifkannya setelah pembukaan jika pengguna tidak meminta pengurangan gerak.

**Verifikasi 5.5:** PHPUnit terarah 30/30 (745 asersi), Node 18/18, lint PHP/JS, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil. Hash bundle tetap, peringatan lama `@import` masih ada. Detektor Impeccable tanpa temuan. Edge CDP lulus 20/20 setelah perbaikan dan pembuatan ulang fixture: lima viewport dan empat kondisi 5.4, termasuk fokus, posisi awal, nama dan lokasi panjang, foto gagal, musik serta pintasan ke target simulasi yang tersedia. Tidak ada overflow horizontal halaman terukur. Cuplikan 390 dan 1024 px diperiksa. Fixture lokal `Temp/kilo` memakai HTML sintetis, SVG pengganti foto, audio simulasi dan font eksternal diblokir. Belum menguji foto, audio atau perangkat fisik nyata.

### 5.6: Kutipan Elegant White

Indeks memuat `sections/quote.blade.php` setelah Hero dan kontrol musik opsional hanya jika `filled($couple?->quote)`. Tanpa pasangan atau bila `couple.quote` kosong atau hanya berisi spasi dan baris baru, seluruh bagian dilewati, termasuk jarak dan ornamen. Tidak ada kutipan agama bawaan, pengaturan baru atau perubahan database.

Blade menampilkan kutipan sebagai teks ter-escape dalam `<blockquote dir="auto">`. Emoji pelanggan tetap utuh. `white-space: pre-line` mempertahankan pergantian baris dan `overflow-wrap: anywhere` membungkus teks panjang tanpa spasi. Ranting SVG berversi menutup kutipan dengan pemisah yang lebih pendek daripada pemisah Hero.

**Verifikasi 5.6:** PHPUnit terarah 31/31 (754 asersi), Node 18/18, lint PHP, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil. Hash bundle tetap (`app-7AVzvDjm.js`, `app-D3taxKkc.css`); peringatan lama `@import` di `resources/css/app.css:7` masih ada. Detektor Impeccable pada indeks, Quote dan CSS tema menghasilkan `[]`.

Edge CDP lulus 20/20 pada 320 x 568, 390 x 844, 844 x 390, 1024 x 768 dan 1440 x 900. Setiap ukuran mencakup kutipan kosong, multibaris, pendek dan panjang tanpa spasi dengan baris penutup. Tidak ada luapan teks terukur. Pada cuplikan 390 px, kutipan multibaris terbaca utuh dalam tiga baris; pada 1024 px, kutipan pendek tetap satu baris. Teks tidak bertumpuk dengan kontrol musik atau ranting. Fixture lokal memakai HTML sintetis, SVG pengganti foto, audio simulasi dan font cadangan karena font eksternal diblokir. Media produksi dan perangkat fisik belum diuji.

### 5.7: Profil mempelai Elegant White

Indeks memuat `sections/couple-profile.blade.php` setelah Quote jika `$sections['couple']` aktif dan setidaknya satu mempelai memiliki nama. Menonaktifkan `show_couple` menyembunyikan profil tanpa mengubah Hero atau Quote. Setiap profil mengutamakan nama lengkap, lalu nama panggilan. Profil tanpa nama dilewati. Label Putra dari atau Putri dari hanya muncul jika nama orang tua terisi. Blade menampilkan teks ter-escape dengan `dir="auto"` pada nama dan `<bdi>` untuk nama orang tua.

Foto lokal atau eksternal hanya dimuat jika kolom foto terisi agar accessor tidak memberikan foto stok Unsplash. Gambar yang gagal dimuat dilepas tanpa menyisakan bingkai. Foto berada di atas teks pada layar kecil dan berselang kiri dan kanan mulai 42rem. Tidak ada perubahan database, logika bersama atau Minang Premium.

**Verifikasi 5.7:** PHPUnit terarah 32/32 (771 asersi, termasuk 17 asersi profil), Node 18/18, lint PHP, `node --check` pada skrip uji, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil. Hash bundle tetap (`app-7AVzvDjm.js`, `app-D3taxKkc.css`); peringatan lama `@import` di `resources/css/app.css:7` masih ada. Detektor Impeccable pada indeks, profil dan CSS menghasilkan `[]`.

Edge CDP lulus 20/20 pada 320 x 568, 390 x 844, 844 x 390, 1024 x 768 dan 1440 x 900, masing-masing tanpa pasangan, tanpa foto, dengan foto simulasi dan dengan gambar rusak serta teks panjang. Lima cuplikan diperiksa, termasuk profil penuh pada 390 px dan susunan berselang pada 1024 px. Tidak ada luapan horizontal terukur atau bingkai kosong setelah gambar gagal. Fixture HTML sintetis memakai SVG pengganti foto, simulasi audio dan font cadangan. Media produksi, font eksternal dan perangkat fisik belum diuji.

### 5.8: Hitung mundur Elegant White

Indeks memuat `sections/countdown.blade.php` setelah profil bila `$sections['countdown']` aktif dan `$invitationConfig['targetDate']` tersedia. Tanpa pasangan, tanggal atau jam mulai, atau saat `show_countdown` dimatikan, Blade melewati bagian ini. Satu `countdown(targetDate)` memakai modul bersama dan waktu ISO 8601 dengan offset zona acara utama. Bagian tetap tersembunyi untuk waktu yang sudah lewat dan menghilang ketika hitungan mencapai nol. Tidak ada perubahan logika bersama, database atau Minang Premium.

Di bawah judul Menuju hari pernikahan, `role="timer"` mengelompokkan Hari, Jam, Menit dan Detik dalam satu baris dengan garis pemisah tipis. Angka memakai minimal dua digit tanpa memotong jumlah hari.

**Verifikasi 5.8:** PHPUnit terarah 33/33 (779 asersi, termasuk 8 asersi baru), Node 18/18, lint PHP/JS, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil. Hash bundle tetap; peringatan lama `@import` di `resources/css/app.css:7` masih ada. Detektor Impeccable pada indeks, Countdown dan CSS tema menghasilkan `[]`.

Edge CDP lulus 20/20 pada 320 x 568, 390 x 844, 844 x 390, 1024 x 768 dan 1440 x 900: tanpa acara, tanpa jam mulai, waktu mendatang dan waktu lewat. Lima cuplikan menunjukkan 123 hari, 04 jam, 05 menit dan 06 detik sejajar tanpa luapan. Pada 390 px, detik berubah dari 02 ke 01 lalu 00 dan bagian tersembunyi. Fixture lokal memakai jam simulasi, font cadangan, media dan target pintasan sintetis. Perangkat fisik dan font eksternal belum diuji.

### 5.9: Rangkaian acara Elegant White

Indeks memuat `sections/events.blade.php` saat `$sections['events']` aktif. Lembar jadwal memakai ID `#events` yang digunakan Hero dan merender semua acara sesuai urutan koleksi undangan. Setiap entri menampilkan tanggal lokal Bahasa Indonesia, waktu bila tersedia, nama acara, lokasi dan detail alamat yang terisi. Bila nama tidak tersedia, gunakan label tipe acara atau `Acara`. URL peta hanya muncul bila terisi.

Kalender per acara memakai `EventCalendar::make()` dan modul bersama. Aksi Kalender menampilkan Google Calendar, unduhan `.ics`, dan keterangan durasi satu jam yang ditandai sebagai perkiraan bila perlu. Panel tertutup secara default, memiliki `aria-expanded` dan `aria-controls`, serta tombol Escape mengembalikan fokus ke toggle. Acara tanpa waktu mulai tetap ditampilkan tanpa aksi kalender. Tidak ada perubahan database, modul bersama atau Minang Premium.

**Verifikasi 5.9:** PHPUnit terarah 34/34 (799 asersi, termasuk 20 asersi jadwal), Node 18/18, lint PHP/JS, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil. Hash bundle tetap; peringatan lama `@import` di `resources/css/app.css:7` masih ada. Detektor Impeccable pada indeks, Events dan CSS tema menghasilkan `[]`.

Edge CDP lulus 20/20 pada 320 x 568, 390 x 844, 844 x 390, 1024 x 768 dan 1440 x 900. Memeriksa target pintasan `#events` yang sebenarnya, ukuran tombol kalender, buka/tutup panel, Escape dan pengembalian fokus, selain regresi Cover, Hero, Couple, Countdown, musik dan Quote. Lima cuplikan diperiksa; layout jadwal berubah dari satu kolom ke susunan tanggal dan detail berdampingan di layar lebar. Fixture lokal memakai acara sintetis, SVG pengganti foto dan font cadangan. Peta, kalender Google, unduhan ICS serta perangkat fisik tidak diuji dengan layanan eksternal atau perangkat nyata.

### 5.10: Cerita Elegant White

`sections/love-story.blade.php` menampilkan Cerita Kami (`#timeline`) setelah jadwal bila `$sections['timeline']` aktif. Setiap bab mengikuti urutan cerita. Bulan dan tahun, lokasi serta foto pelanggan bersifat opsional. Jika judul kosong, gunakan label tipe atau `Sebuah cerita`. Narasi ditampilkan sebagai teks ter-escape dengan pergantian baris asli. Mulai 42rem, foto berselang kiri dan kanan. Tanpa foto atau jika pemuatan gagal, teks memakai lebar penuh.

**Verifikasi 5.10:** 16 asersi mencakup urutan, data kosong, narasi multibaris, escaping, foto lokal dan eksternal tanpa foto stok serta `show_timeline=false`.

### 5.11: Album Elegant White

Indeks menyaring galeri aktif menjadi foto yang terlihat dan memiliki `file_path`. Koleksi ini juga menjadi sumber alternatif foto sampul. `sections/gallery.blade.php` menyusun satu foto besar diikuti sepasang foto dengan keterangan opsional. Foto yang gagal dimuat dilepas bersama keterangannya. Album `#gallery` tidak tampil jika tidak ada foto tersisa.

**Verifikasi 5.11:** 5 asersi mencakup penyaringan foto tersembunyi, video dan path kosong, escaping keterangan serta `show_gallery=false`. Gambar besar dalam `<dialog>` baru dibuat saat foto dipilih (`x-if="selected"`). Edge memeriksa pembesaran, tombol Tutup foto, fokus kembali ke pemicu dan album yang seluruh gambarnya gagal dimuat.

### 5.12: Hadiah pernikahan Elegant White

`sections/wedding-gift.blade.php` memakai `$weddingGifts` untuk menampilkan bank, nomor dan pemilik rekening aktif yang lengkap. Setiap rekening memiliki `copyAccount()` sendiri. Nol di awal nomor dipertahankan. Jika penyalinan gagal, tamu dapat mencoba lagi atau menyalin manual. QR hanya muncul untuk entri `$giftsWithQr`; kegagalan gambar tidak menghilangkan rekening.

**Verifikasi 5.12:** 40 asersi lintas tiga tampilan (Elegant White, Minang Premium dan publik) memeriksa rekening dan QR. Edge memeriksa kegagalan penyalinan, percobaan ulang dan status terpisah untuk dua rekening.

### 5.13: RSVP dan buku tamu Elegant White

`sections/rsvp-form.blade.php` dan `sections/wish-board.blade.php` mengikuti `allow_rsvp` dan `allow_wishes` secara independen. Tanpa token, keduanya menampilkan petunjuk tautan pribadi tanpa formulir atau permintaan jaringan. `rsvpForm()` menampilkan konfirmasi bagi tamu yang sudah merespons. `wishBoard()` menangani pemuatan, daftar kosong, kegagalan, percobaan ulang, pengiriman dan suka. Nama dan pesan ditampilkan sebagai teks.

**Verifikasi 5.13:** 10 asersi mencakup token, status tamu, pengaturan dan pintasan. Edge menguji target Hero asli `#events` dan `#rsvp`, RSVP hadir untuk lima orang dan tidak hadir (`guest_count: null`), kunjungan ulang, pemuatan ulang ucapan setelah gagal, pengiriman teks berisi markup dan tombol suka setelah berhasil.

### 5.14: Penutup dan navigasi Elegant White

`sections/footer.blade.php` selalu menutup surat dengan ranting SVG dan ucapan terima kasih. Tanda tangan memakai nama kedua mempelai jika lengkap. Navigasi SVG hanya menawarkan Acara, RSVP dan Buku tamu jika bagian terkait aktif. Kembali ke atas menuju `#hero` tanpa membuka ulang sampul.

**Verifikasi 5.14:** 5 asersi memeriksa nama dan tujuan aktif. Edge memeriksa navigasi kembali ke Hero.

### 5.15: Animasi dan transisi Elegant White

`public/themes/elegant-white/css/style.css` memusatkan gerak pada pembukaan surat. Hero muncul sekali dengan `letter-unfold` selama 360 ms dari posisi 12 px lebih rendah. Warna teks dan latar tombol serta tautan bertransisi selama 160 ms. Efek ini hanya aktif saat `prefers-reduced-motion: no-preference`, tanpa animasi berulang pada tiap bagian.

**Verifikasi 5.15:** Edge memeriksa `animationName` Hero setelah pembukaan: `letter-unfold` pada mode normal dan `none` pada mode `reduce`.

#### Verifikasi terpadu 5.10–5.15

PHPUnit terarah 38/38 (848 asersi), Node 18/18, lint PHP, `node --check` pada skrip uji, `git diff --check` dan `npm run build -- --no-emptyOutDir` berhasil. Bundle tetap `app-D3taxKkc.css` dan `app-7AVzvDjm.js`. Peringatan lama urutan `@import` di `resources/css/app.css:7` masih ada. Detektor Impeccable pada Blade dan CSS Elegant White menghasilkan `[]`.

Edge CDP lulus 20/20 pada 320 x 568, 390 x 844, 844 x 390, 1024 x 768 dan 1440 x 900. Setiap ukuran mencakup data minimal, tanpa foto, foto simulasi serta gambar rusak dengan teks panjang. Skrip menunggu dokumen dan Alpine siap sebelum berinteraksi. Hitung mundur juga tersembunyi setelah detik berubah dari 02 ke 01 lalu 00.

Dua cuplikan akhir (`letter515-390.png` dan `letter515-1024.png`) diperiksa langsung dari Cerita Kami sampai footer setelah pengiriman RSVP dan ucapan. Bab tanpa foto sejajar dengan tepi kiri isi. Keterangan album, nomor rekening, konfirmasi RSVP dan ucapan terbaca tanpa tumpang tindih. Navigasi penutup tersusun dalam dua baris pada 390 px dan satu baris pada 1024 px.

Fixture lokal memakai HTML Laravel sintetis, SVG ranting sebagai pengganti foto dan QR, font cadangan serta simulasi jam, audio, jaringan dan clipboard. Ini bukan pengujian langsung server Laravel, media produksi, pembayaran, clipboard sistem, Google Calendar, impor ICS, font eksternal atau perangkat fisik. Tidak ada perubahan database, modul bersama atau Minang Premium. Pendaftaran `elegant-white` dan uji pergantian oleh admin tetap menunggu persetujuan terpisah.

### 5.16: Pendaftaran Elegant White

Untuk instalasi baru, `ThemeSeeder` memanggil `ElegantWhiteThemeSeeder` setelah tema bawaan. Pada database yang sudah berisi data, jalankan hanya `php artisan db:seed --class=ElegantWhiteThemeSeeder`. Seeder khusus memakai `firstOrCreate` berdasarkan slug `elegant-white` agar tidak menduplikasi tema atau menimpa perubahan admin. `classic-white` tetap merupakan tema terpisah.

Tema baru aktif di urutan terakhir dengan palet 5.2 dan Cormorant Garamond. Status nonpremium dan harga `0.00` mengikuti default tabel, bukan keputusan harga layanan. Tidak ada perubahan skema.

**Verifikasi 5.16:** PHPUnit terarah 39/39 (858 asersi) dan lint PHP lulus. SQLite `:memory:` menguji instalasi baru dan pendaftaran ulang setelah status serta harga diubah. Di `wedding_invitation` lokal, jumlah tema naik dari 9 menjadi 10. Tepat satu `elegant-white` terdaftar (ID 10, aktif, urutan 10). Resolver tanpa alias menemukan `templates.elegant-white.index`. Pemeriksaan sebelum dan sesudah menunjukkan isi 9 tema lama serta 3 undangan identik. Pergantian oleh admin belum diuji dan tetap menjadi Task 5.17.

### 5.17: Pergantian template oleh admin

`tests/Feature/InvitationTemplateAvailabilityTest.php` menguji admin pemilik yang mengganti Minang Premium ke Elegant White lalu kembali ke Minang Premium pada satu undangan sintetis. Tes memeriksa pilihan di halaman edit, mengirim `PUT` dengan judul, kuota dan status aktif yang sama, lalu memeriksa pilihan tersimpan di halaman detail.

Sebelum setiap kunjungan tamu berikutnya, tes membandingkan seluruh kolom undangan kecuali `theme_id` dan `updated_at`, serta isi 11 tabel terkait: pasangan, acara, cerita, galeri, hadiah, musik, relasi musik, tamu, RSVP, ucapan dan pengaturan. Pemeriksaan dilakukan sebelum membuka tautan agar kenaikan statistik kunjungan tidak dianggap sebagai dampak pergantian tema.

Tautan tamu yang sama merender Blade dan CSS tema tujuan pada kedua arah. `invitationConfig` dan `sections` tetap sama. Galeri dan RSVP yang sudah dikonfirmasi tetap tampil, sedangkan cerita, musik dan buku tamu tetap tersembunyi tanpa menghapus datanya.

**Verifikasi 5.17:** Tes HTTP Laravel pada SQLite `:memory:` lulus 1/1 (55 asersi). Regresi PHPUnit terarah 40/40 (913 asersi), Node 18/18, lint PHP dan `git diff --check` lulus. Tidak ada perubahan kode aplikasi, data lokal atau kunjungan ke tautan tamu nyata. Pengujian ini bukan simulasi klik di browser.

## Phase 6: Sistem pratinjau

**Hasil:** Pengunjung dapat membandingkan demo dengan data contoh. Pratinjau pribadi hanya menampilkan template yang ditetapkan admin. Akses pelanggan dibuka setelah pemeriksaan hak akses Phase 8 dan 9 tersedia.

- [x] **6.1** Tentukan alur demo publik dan pratinjau pribadi.
- [x] **6.2** Siapkan data contoh yang sama untuk semua demo.
- [x] **6.3** Buat route demo, misalnya `/demo/minang-premium` dan `/demo/elegant-white`.
- [x] **6.4** Buat controller pratinjau.
- [x] **6.5** Buat pratinjau pribadi yang hanya dapat diakses oleh pengguna yang berhak.
- [x] **6.6** Pisahkan aksi demo publik menuju pilihan layanan dari pratinjau pribadi tanpa tombol ganti tema.
- [x] **6.7** Pastikan pratinjau tidak mengubah undangan aktif, statistik tamu, RSVP, atau ucapan asli.

### 6.1: Alur demo dan pratinjau (keputusan, belum diimplementasikan)

Saat ini tombol Lihat Preview dan iframe admin memakai `guests->first()` dan `invitation.show`. Memuat iframe saja dapat menandai tamu sebagai sudah membuka undangan atau menaikkan `total_views`. Tanpa tamu, pratinjau tidak tersedia. Kedua titik masuk harus beralih bersama ke jalur pribadi pada 6.5.

| Mode | Titik masuk dan data | Hasil |
|---|---|---|
| `demo` (baru) | Katalog atau `GET /demo/{slugTema}`, tanpa login. Satu set data sintetis yang sama untuk semua desain, tanpa membaca undangan pelanggan. | Lihat desain, kembali membandingkan atau pilih layanan untuk tema itu di katalog Phase 7. Tidak menetapkan tema atau membuat pesanan. |
| `preview` (baru) | Dari undangan terpilih, buka `GET /invitations/{invitation}/preview` setelah login dan pemeriksaan izin. Gunakan konten dan pengaturan terakhir yang tersimpan, termasuk draf tanpa tamu. | Lihat hasil dengan tema yang ditetapkan, lalu kembali ke ruang kerja. Tanpa pilihan layanan, ganti tema atau publikasi. |
| `guest` (tetap) | `/invitation/{slug}/{token}` dengan tamu yang cocok pada undangan tersebut. | Template undangan, kunjungan dan interaksi tamu asli. |
| `public` (tetap) | Route yang sama tetap memerlukan segmen `{token}`. Bila token diteruskan middleware tetapi tidak cocok dengan tamu undangan, controller memakai `front.invitation.show`. | Jalur lama tanpa identitas tamu, bukan cara membuka demo atau pratinjau. |

**Pemilihan tema dan akses**

- Demo hanya untuk tema aktif dengan tampilan sendiri (`resolve` dengan `allowLegacy: false`). Pratinjau membaca tema dari undangan, mengikuti aturan tamu termasuk alias lama. Tema tidak tersedia menghasilkan 404, bukan desain pengganti. Parameter URL tidak dapat mengganti mode atau menimpa tema pribadi.
- Phase 6 membatasi pratinjau pada akun admin aktif yang berwenang. Periksa akses admin dan cakupan undangan pada setiap permintaan, termasuk iframe dan URL langsung (aturan detail saat ini: pemilik atau `super_admin`). Arahkan pengguna anonim ke login dan tolak akses di luar izin dengan 403. Jangan simpan respons pribadi di cache bersama.
- Setelah Phase 8 dan 9, pelanggan kedua layanan hanya dapat meninjau undangan sendiri. Revisi dan persetujuan Terima Beres dilakukan di luar tampilan tamu. Pada 10.17, gunakan URL pribadi yang sama untuk ukuran ponsel, desktop dan layar penuh; muat ulang setelah penyimpanan berhasil.

**Batas interaksi kedua mode baru**

- Server menetapkan `$mode` secara eksplisit. `InvitationTemplateData::make()` saat ini mengartikan tamu null sebagai `public`, jadi null saja tidak cukup. Gunakan kontrak data bersama, `$guest = null`, token null dan sapaan generik. Jangan membuat tamu atau memanggil `Front\InvitationController::show()` untuk merender pratinjau atau demo.
- Beri penanda Demo atau Pratinjau pribadi. Pertahankan pembukaan, navigasi, musik, hitung mundur dan galeri sesuai data. Tunjukkan data pribadi yang belum lengkap tanpa mengisinya dengan contoh. Demo tidak memuat rekening atau QR pembayaran nyata.
- Bila section aktif, tampilkan RSVP dan ucapan sebagai contoh hanya-baca dengan keterangan bahwa respons tidak dikirim. Jangan memuat ucapan asli, ID ucapan asli, log kunjungan atau aksi suka. Route baru hanya membaca. Endpoint penulisan harus memeriksa hak interaksi tamu di server, bukan mengandalkan tombol nonaktif atau nilai `mode` dari klien. Perhatikan khusus `POST /wishes/{wish}/like` yang saat ini hanya menerima ID ucapan.

**Penerimaan 6.7:** Uji kedua desain, alias lama, tema tidak tersedia, akses lintas akun, undangan tanpa tamu dan dengan tamu. Bandingkan sebelum dan sesudah membuka serta memuat ulang tab dan iframe: konten, tema, publikasi, statistik, log, RSVP, ucapan dan jumlah suka harus tetap sama. Periksa juga permintaan jaringan dan regresi jalur `guest` serta `public` dengan data sintetis.

**Verifikasi 6.1:** Alur dicocokkan dengan `PRODUCT.md`, `routes/web.php`, `CheckGuestToken`, controller undangan frontend dan admin, Blade detail admin, `InvitationTemplateData`, `InvitationTemplateResolver`, `WishController` dan target 10.17. Pemeriksaan statis dan dokumentasi saja. Perilaku aplikasi belum berubah.

### 6.2: Data demo bersama

`App\View\InvitationDemoData::make($slug)` membuat model baru di memori setiap kali dipanggil. Gunakan hasilnya langsung sebagai data Blade untuk tema yang dipilih terpisah. Mode `demo` bukan jalur lama `public` (`isPublic` false); tamu dan token null. Data Arga dan Laras mencakup profil, kutipan, akad dan resepsi pada Sabtu setelah tiga bulan dari hari ini (WIB), empat cerita, foto lokal per tema di `public/assets/demo/` serta hadiah `DEMO-XXXX` tanpa QR. Pengaturan mengikuti bawaan bersama. Musik nonaktif karena belum ada audio demo. Jangan mengambil media pelanggan.

**Verifikasi 6.2:** `php vendor/bin/phpunit --do-not-cache-result tests/Feature/InvitationDemoDataTest.php` lulus (2 tes, 39 asersi), termasuk pergantian tahun, isolasi antarsalinan dan render Minang Premium serta Elegant White tanpa kueri database. PHPUnit terarah 42/42 (952 asersi), Node 20/20, lint PHP, pembacaan XML kedua SVG dan build `npm run build -- --no-emptyOutDir` berhasil. Peringatan lama `@import` di `resources/css/app.css:7` tetap ada. Render Blade tanpa Vite, belum menguji browser. Route, controller dan tampilan interaksi hanya-baca belum diterapkan.

### 6.3: Route demo publik

`GET /demo/{slugTema}` (`demo.show`) memakai `InvitationDemoData::make()` tanpa login atau token. Hanya tema aktif terdaftar dengan Blade sendiri yang dapat dibuka. Resolver memeriksa slug tanpa alias lama. Handler sementara di `routes/web.php` akan dipindahkan ke controller pada 6.4. Route tamu tetap terpisah.

**Verifikasi 6.3:** `php artisan route:list --path=demo -v` menampilkan satu route GET/HEAD dengan middleware `web`. Dua tes HTTP (37 asersi) mencakup Minang Premium, Elegant White, parameter yang tidak boleh menimpa mode, token atau tema, nol undangan dan tamu baru, 404 untuk tema tidak tersedia dan 405 untuk POST. PHPUnit terarah 44/44 (989 asersi, SQLite `:memory:`), Node 20/20, lint PHP dan build `npm run build -- --no-emptyOutDir` berhasil dengan peringatan lama `@import` di `resources/css/app.css:7`. Render HTTP tanpa Vite, belum diuji di browser. Pemeriksaan isolasi lengkap tetap pada 6.7.

### 6.4: Controller pratinjau

`Front\InvitationPreviewController::demo()` menggantikan closure 6.3. URL, nama route, pemeriksaan tema aktif tanpa alias, dan data dari `InvitationDemoData::make()` tetap sama. Pratinjau pribadi dan penggantian tautan serta iframe admin menunggu 6.5.

**Verifikasi 6.4:** `php artisan route:list --path=demo -v` menunjukkan `demo.show` menuju `Front\InvitationPreviewController@demo` dengan middleware `web`. PHPUnit terarah 44/44 (989 asersi, SQLite `:memory:`), termasuk tes HTTP kedua demo dan regresi undangan lama. Node 20/20, lint PHP kedua file dan `npm run build -- --no-emptyOutDir` berhasil. Peringatan lama `@import` di `resources/css/app.css:7` tetap ada. Render HTTP tanpa Vite, belum diuji di browser.

### 6.5: Pratinjau pribadi

Tombol dan iframe detail admin memakai `GET /invitations/{invitation}/preview` (`invitations.preview`) tanpa memuat daftar tamu. Akun aktif `admin` pemilik atau `super_admin` melihat data tersimpan dengan tema yang ditetapkan, termasuk alias lama. Respons `private, no-store`, mode `preview`, tanpa tamu atau token. Akun nonaktif mengikuti middleware yang mengeluarkan pengguna dan mengarahkannya ke login.

**Verifikasi 6.5:** `php artisan route:list --name=invitations.preview -v` memastikan middleware login, akun aktif, role dan kepemilikan. Tes HTTP `private_preview` lulus (23 asersi, SQLite `:memory:`), termasuk tanpa tamu, parameter diabaikan, alias nonaktif, akses lintas akun, editor, super admin dan tema hilang.

### 6.6: Aksi sesuai mode

Sampul kedua tema menandai mode. Setelah hero, demo membuka pilihan Buat Sendiri atau Terima Beres di halaman yang sama tanpa penyimpanan, harga atau pesanan. Hubungkan ke katalog pada Phase 7. Pratinjau pribadi tidak menawarkan layanan atau ganti tema. Tautan kembali ke editor hanya tampil di luar iframe. RSVP dan ucapan memakai contoh statis sesuai pengaturan section, bukan form tamu.

**Verifikasi 6.6:** PHPUnit tiga suite data dan ketersediaan 37/37 (974 asersi). Edge headless 8/8 (390 dan 1440 px, kedua tema dan mode) memakai HTML Blade sintetis dengan bundle lokal, tanpa permintaan tamu, form respons atau overflow horizontal terukur. Cuplikan ponsel diperiksa. Detektor Impeccable tanpa temuan. Pengujian browser terpisah dari autentikasi HTTP Laravel.

### 6.7: Isolasi pratinjau dan demo

RSVP, baca dan kirim ucapan serta log kunjungan memerlukan token tamu yang cocok dengan slug undangan. `POST /wishes/{wish}/like` tetap memakai URL lama tetapi kini memerlukan `token` tamu undangan terkait di badan JSON dan ucapan yang disetujui serta tidak disembunyikan. Terapkan bundle Vite baru bersama backend. Halaman tamu yang masih memakai JS lama perlu dimuat ulang. Jalur tampilan `public` tetap ada, tetapi log tanpa tamu yang cocok tidak disimpan.

**Verifikasi 6.7:** Tes HTTP `preview_and_demo` lulus 4/4 (188 asersi, Minang Premium, kedua alias dan Elegant White). Dua putaran akses detail admin dan URL pratinjau, ditambah demo untuk kedua tema langsung, tidak mengubah snapshot 14 tabel termasuk undangan terbit, tema, konten, pengaturan, tamu, log, RSVP, ucapan dan suka. Tes `guest_actions` memeriksa penolakan token tidak sesuai, suka tanpa token dan ucapan tersembunyi. Regresi terarah termasuk musik 51/51 (1.264 asersi, SQLite `:memory:`), Node 20/20, lint PHP, `git diff --check` dan build `npm run build -- --no-emptyOutDir` berhasil. Peringatan lama `@import` tetap ada.

Edge headless 10/10 dengan bundle akhir: delapan halaman pada 390 x 844 dan 1440 x 844 serta dua iframe 390 px. Tautan editor tersembunyi dalam iframe. Tidak ada permintaan ke endpoint tamu atau exception JS yang teramati. HTML Blade sintetis disajikan lokal, bukan sesi login browser langsung ke Laravel. Tidak ada tautan tamu nyata atau perangkat fisik yang diuji.

## Phase 7: Katalog publik dan pilihan layanan

**Hasil:** Pelanggan dapat membandingkan desain dan layanan sebelum mengirim pesanan ke admin. Katalog tidak mengubah tema undangan.

- [x] **7.1** Rancang tampilan dan alur penggunaan katalog.
- [x] **7.2** Siapkan gambar pratinjau setiap template.
- [x] **7.3** Buat halaman katalog untuk tema aktif yang tersedia.
- [x] **7.4** Tambahkan kategori tema.
- [x] **7.5** Tambahkan filter dan pencarian.
- [x] **7.6** Hubungkan tombol **Lihat Demo** dengan demo template.
- [x] **7.7** Tampilkan perbandingan Buat Sendiri dan Terima Beres beserta harga dan fitur untuk tema pilihan.
- [x] **7.8** Hubungkan **Pesan Tema** ke WhatsApp admin dengan nama, kode tema, dan layanan.
- [x] **7.9** Uji alur katalog sampai pesan WhatsApp untuk kedua layanan tanpa membuat akun atau mengubah undangan.

### 7.1: Rancangan katalog publik

**Arah terkonfirmasi:** Langsung tampilkan desain di ponsel. Gunakan galeri editorial terang untuk membantu calon pelanggan membandingkan tema sebelum memilih siapa yang mengerjakan undangan. Pengunjung tidak perlu login. Usulan alamat `/katalog` terpisah dari `/` yang saat ini mengarahkan ke login atau dashboard.

#### Susunan halaman

1. **Kepala halaman:** identitas produk di kiri, Masuk atau Dashboard di kanan. Judul singkat **Pilih desain undangan**. Tanpa banner promosi, carousel otomatis atau penjelasan layanan panjang sebelum galeri.
2. **Pencarian dan kategori:** satu baris ringkas setelah 7.4 dan 7.5 tersedia. Cari berdasarkan nama atau kode. Kategori bawaan Semua. Tampilkan jumlah hasil dan cara menghapus filter. Jangan menampilkan kontrol yang belum berfungsi.
3. **Galeri:** gunakan latar kertas hangat, teks tinta gelap, judul serif, isi dan kontrol sans serif. Sisakan ruang putih di antara gambar, tanpa bingkai ponsel tebal. Warna khas tiap tema tetap berada di dalam pratinjau. Tampilkan Minang Premium dan Elegant White dengan ukuran dan bobot yang sama, memakai pasangan serta data contoh 6.2.
4. **Setiap desain:** pratinjau sampul rasio 4:5 dengan nama pasangan utuh, nama tema, kode stabil (usulan: slug), kategori bila tersedia, harga kedua layanan bila terkonfirmasi, lalu **Lihat Demo** dan **Pilih Layanan**. Gambar juga membuka demo. Jangan jadikan seluruh kartu satu tautan yang membungkus kedua aksi.

```text
Ponsel                          Desktop
Identitas              Masuk    Identitas                                 Masuk
Pilih desain undangan           Pilih desain undangan
[Cari nama/kode] [Kategori]     [Cari nama atau kode] [Kategori]   Jumlah hasil
[Sampul tema pertama      ]     [Sampul Minang Premium]  [Sampul Elegant White]
Nama tema dan kode              Minang Premium           Elegant White
Harga per layanan               Kode dan harga           Kode dan harga
Lihat Demo | Pilih Layanan      Lihat Demo | Pilih...    Lihat Demo | Pilih...
```

Satu kolom di ponsel, dua mulai 768 px, maksimal tiga pada layar lebar bila koleksi bertambah. Pada 375 x 667, bagian atas sampul pertama harus terlihat tanpa menggulir. Nama panjang dan aksi boleh turun baris. Gunakan target sentuh minimal 44 px, fokus keyboard terlihat, label kontrol eksplisit, kontras teks isi minimal 4,5:1 dan SVG untuk ikon.

#### Dua jalur menuju pesanan

- **Ingin mencoba:** Lihat Demo membuka `demo.show` di tab yang sama. Kembali ke katalog memulihkan pencarian, filter, posisi dan fokus pada tema asal. Dari demo langsung, sediakan jalur ke katalog tanpa bergantung pada riwayat browser. Hubungkan pilihan sementara 6.6 ke perbandingan dengan tema dan layanan pilihan tetap terisi.
- **Sudah memilih desain:** Pilih Layanan langsung membuka perbandingan tanpa wajib melihat demo. Tampilkan nama, kode dan gambar kecil tema yang dipilih, lalu kedua layanan berdampingan di desktop atau berurutan di ponsel. Gunakan satu kelompok pilihan. Tanpa pilihan dari demo, jangan memilihkan layanan secara otomatis.
- **Buat Sendiri:** pelanggan mengisi dan menerbitkan sesuai paket. **Terima Beres:** admin mengisi dan menerbitkan setelah pelanggan menyetujui. Bandingkan harga akhir, pelaksana, publikasi, fitur, batas dan revisi yang sudah ditetapkan. Keduanya menyediakan pengelolaan tamu dan berbagi undangan. Kembali ke galeri tidak mengganti tema undangan pelanggan.
- **Pesan Tema:** setelah memilih layanan, tampilkan ringkasan tema, kode, layanan dan harga sebelum membuka draf WhatsApp admin. Pengunjung sendiri yang mengirim pesan. Jangan menyatakan pesanan berhasil, membuat akun, memberikan akses atau mengubah undangan. Konfirmasi admin tetap manual.

#### Kondisi khusus dan penerimaan

- Hanya tawarkan tema aktif dengan tampilan sendiri sesuai aturan demo, tanpa alias lama. Bila tema tidak lagi tersedia, hentikan pemesanan dan tawarkan kembali ke galeri. Jika gambar gagal, pertahankan nama dan aksi dengan keterangan gambar tidak tersedia, bukan sampul tema lain.
- Bedakan katalog kosong, pencarian tanpa hasil (Hapus filter), dan kegagalan memuat (Coba lagi). Saat memuat, pertahankan ruang gambar agar tombol tidak bergeser.
- `themes.price` tunggal dan `is_premium` belum menentukan harga per layanan. Jangan menampilkan angka bawaan nol sebagai Gratis. Gunakan **Harga belum tersedia** bila belum dikonfirmasi. Kategori, sumber harga per kombinasi, batas paket, jatah revisi dan nomor WhatsApp resmi perlu dipastikan sebelum fitur terkait diaktifkan. Jangan membuat tautan pemesanan jika tujuan atau penawaran belum siap.
- Pada 7.9, uji kedua jalur untuk dua tema dan dua layanan di ponsel dan desktop, termasuk navigasi keyboard, pemulihan filter, keadaan kosong dan isi draf WhatsApp. Pastikan tidak perlu login dan tidak ada perubahan akun, undangan atau statistik tamu.

**Verifikasi 7.1:** Rancangan dicocokkan dengan `PRODUCT.md`, alur 6.6, `routes/web.php`, skema `themes` dan cakupan 7.2 sampai 7.9. Pemeriksaan dokumentasi saja. Halaman, gambar dan integrasi WhatsApp belum dibuat.

### 7.2: Gambar pratinjau katalog

Dua aset pratinjau katalog dibuat dari sampul template sebenarnya menggunakan data demo sintetis Arga Pradana dan Laras Wulandari. Aset disimpan sebagai WebP lossless dengan ukuran 800 x 1000 px (rasio 4:5): `public/themes/minang-premium/preview.webp` berukuran 98.456 byte dan `public/themes/elegant-white/preview.webp` berukuran 13.574 byte. Render dilakukan melalui Edge Headless CDP pada viewport 800 x 1000, lalu diekspor dengan FFmpeg `libwebp`, `-lossless 1` dan `-compression_level 6`.

**Verifikasi 7.2:** `ffprobe` mengonfirmasi codec `webp`, dimensi 800 x 1000 dan pixel format `argb` pada kedua aset. Pembacaan visual memastikan sampul utuh tanpa cropping, pasangan dan tombol terbaca, serta identitas Minang Premium (songket, Rumah Gadang, marun-emas) dan Elegant White (monogram, botani, editorial) tetap terlihat. Frame `rgba` hasil decode WebP memiliki checksum identik dengan PNG sumber final untuk masing-masing tema, sehingga ekspor lossless terverifikasi. Tes terarah `php vendor/bin/phpunit --do-not-cache-result tests/Feature/InvitationDemoDataTest.php tests/Unit/TemplateStructureTest.php` lulus 4/4 dengan 79 asersi. Tidak ada perubahan aplikasi, database atau dependency.

### 7.3 sampai 7.6: Galeri dan demo

`GET /katalog` terbuka tanpa login. `CatalogController` mengurutkan tema aktif dengan tampilan sendiri berdasarkan `order` dan nama, tanpa alias lama. Gambar dan Lihat Demo membuka `demo.show`. Pilih Layanan langsung ke `/katalog/{slug}/layanan`. Kategori deskriptif awal Adat Minang dan Botani berasal dari `config/catalog.php`, bukan kategori resmi di database. Filter `q` (nama atau kode) dan `category` dibawa melalui URL. Kembali ke katalog memakai fragmen tema serta posisi dan fokus di `sessionStorage` bila tersedia. Pilihan demo setelah hero kini membuka perbandingan dengan layanan tersebut terpilih, menggantikan simulasi 6.6.

**Verifikasi 7.3-7.6:** Tes HTTP mencakup urutan, tema tanpa tampilan, alias, tema nonaktif, katalog kosong, hasil kosong, pencarian dan kategori. Edge memeriksa gambar pertama terlihat pada 375 x 667, fokus keyboard, hasil kosong, serta kembali ke tautan asal dengan filter dan posisi gulir terjaga pada kedua tema.

### 7.7 sampai 7.8: Layanan dan WhatsApp

Perbandingan menjelaskan pengisian, publikasi, persetujuan dan fitur bersama. Tanpa layanan dari demo, pengguna memilih sendiri sebelum melihat ringkasan. Kuota dan revisi perlu dikonfirmasi. Isi `CATALOG_WHATSAPP` dengan digit internasional tanpa tanda tambah. Tanpa harga atau nomor valid hanya tersedia draf pertanyaan yang bisa disalin.

**Harga Template** (`/admin/prices`): admin dan super admin mengatur rupiah bulat positif per template untuk Buat Sendiri dan Terima Beres. Nilai `themes.settings.catalog_prices` diprioritaskan untuk katalog, draf WhatsApp dan referensi pesanan baru tanpa mengubah pesanan lama. Kolom kosong memakai harga bawaan layanan dari `CATALOG_MINANG_PREMIUM_SELF_PRICE`, `CATALOG_MINANG_PREMIUM_FULL_PRICE`, `CATALOG_ELEGANT_WHITE_SELF_PRICE` atau `CATALOG_ELEGANT_WHITE_FULL_PRICE`. Jika tidak ada harga valid, tampil Harga belum tersedia. Jangan gunakan `themes.price` sebagai harga layanan.

**Verifikasi 7.7-7.8:** Tes memeriksa pilihan awal, layanan tidak valid, konfigurasi kosong atau salah, harga nol, perubahan harga dan tema dinonaktifkan. `/katalog/{slug}/pesan` memeriksa ulang ketersediaan dan harga sebelum mengarahkan ke `wa.me` dengan nama, kode, layanan dan harga. Pengiriman dan konfirmasi manual, tanpa pembuatan pesanan di aplikasi.

### 7.9: Verifikasi alur katalog

**Verifikasi 7.9:** `tests/Feature/CatalogTest.php` 4/4 (132 asersi), termasuk akun, undangan dan tamu sintetis tetap sama serta tidak ada log kunjungan baru. Regresi PHP terarah 51/51 (1.264 asersi), Node 20/20, build `npm run build -- --no-emptyOutDir` berhasil dengan peringatan lama `@import`, detector Impeccable `[]` dan `git diff --check` lulus.

Edge Headless 16/16: dua tema, dua layanan, langsung atau melalui demo, 375 x 667 dan 1440 x 900. Server Laravel lokal memakai SQLite `:memory:` dan konfigurasi sintetis. Pemeriksaan berhenti pada respons pengalihan dan isi draf, tanpa membuka WhatsApp, mengirim pesan, menguji perangkat fisik atau mengaktifkan penawaran produksi.

## Phase 8: Akun dan hak akses pelanggan

**Hasil:** Admin menyediakan akses melalui satu sistem login. Pelanggan hanya dapat mengakses undangan miliknya.

- [x] **8.1** Petakan izin `super_admin`, `admin`, `editor`, dan `customer` serta cakupan pesanan admin.
- [x] **8.2** Tambahkan role `customer` dan pembuatan akun oleh admin tanpa mengubah role lama.
- [x] **8.3** Siapkan aktivasi lewat tautan dan pemulihan kata sandi. Nonaktifkan registrasi publik setelah alur admin siap.
- [x] **8.4** Pisahkan pemilik undangan dari admin pengelola dan terapkan pemeriksaan kepemilikan di server.
- [x] **8.5** Uji akses akun aktif, nonaktif, pemilik, bukan pemilik, dan admin sesuai cakupan.

### 8.1: Matriks izin dan cakupan pesanan admin

#### Kondisi implementasi saat pemetaan 8.1

- Role yang tersimpan baru `super_admin`, `admin` dan `editor`. `customer` belum tersedia.
- `invitations.user_id` dipakai untuk kepemilikan. Saat admin biasa membuat undangan, `InvitationController::store()` menetapkan admin itu sebagai pemilik dan mengisi `is_paid` dengan `true`. Migrasi sudah memuat `is_paid`, `published_at`, `expired_at` dan `max_guests`. Ini belum merupakan alur konfirmasi pembayaran. `managed_by` dan `service_type` belum tersedia.
- Grup pengelolaan pengguna saat ini menerima super admin dan admin. `UserController` memvalidasi role `admin` atau `editor` saat membuat dan memperbarui akun. Bedakan alur ini dari pembuatan akun pelanggan pada 8.2.
- `RoleMiddleware` memberi super admin semua akses, lalu mencocokkan role persis dengan daftar middleware. `isEditor()` bersifat hierarkis di model, tetapi route admin belum memberikan akses kepada editor.
- `CheckInvitationOwner` dan `InvitationController::authorizeOwner()` memberi super admin akses lintas undangan dan membatasi role lain pada `user_id` yang sama. Pemeriksaan ini harus tetap berada di server, bukan hanya pada menu.
- Dashboard super admin mengagregasi seluruh data. Role selain super admin hanya menerima statistik dari relasi `user_id` miliknya. Route pratinjau pribadi saat ini membatasi `super_admin,admin` dan pemilik undangan.

#### Matriks target Phase 8–11 (usulan, belum diterapkan)

| Kemampuan | `super_admin` | `admin` | `editor` | `customer` |
|---|---|---|---|---|
| Membuat atau memilih akun pelanggan | Ya | Untuk pesanan yang ditangani, tanpa akses ke seluruh akun | Tidak | Tidak |
| Mengelola admin dan role | Ya | Tidak | Tidak | Tidak |
| Melihat pesanan | Semua | Hanya yang ditugaskan | Tidak | Hanya ringkasan pesanan miliknya |
| Menetapkan akun, pemilik undangan, layanan dan template | Ya | Ya sesuai cakupan | Tidak | Tidak |
| Mengganti template atas permintaan pelanggan | Semua pesanan | Hanya yang ditugaskan | Tidak | Tidak |
| Mengubah isi undangan | Terima Beres | Terima Beres yang ditugaskan | Tidak | Buat Sendiri miliknya |
| Mengelola tamu dan berbagi tautan | Semua | Sesuai penugasan | Tidak | Miliknya, kedua layanan |
| Melihat RSVP, ucapan dan statistik | Semua | Sesuai penugasan | Tidak | Miliknya, kedua layanan |
| Meminta revisi atau menyetujui hasil Terima Beres | Tidak mewakili pelanggan | Mencatat keputusan pelanggan bila dibantu tanpa login | Tidak | Miliknya |
| Menerbitkan undangan | Terima Beres setelah persetujuan | Terima Beres yang ditugaskan setelah persetujuan | Tidak | Buat Sendiri miliknya sesuai ketentuan |
| Menghapus undangan atau data | Ya dengan audit | Tidak secara default; perlu izin eksplisit | Tidak | Tidak |
| Melihat pratinjau pribadi | Semua undangan | Undangan dalam cakupan | Tidak | Undangan miliknya |

`customer` tidak boleh mengakses endpoint admin, akun lain, undangan yang bukan miliknya, data agregat global, atau mengganti template. Pengguna nonaktif ditolak oleh middleware akun aktif sebelum pemeriksaan kemampuan. Super admin tetap dapat melakukan pemulihan dan penugasan lintas cakupan, tetapi tindakan sensitif perlu dicatat pada task pengelolaan pesanan.

#### Cakupan pesanan admin

Pesanan manual dari katalog dan WhatsApp tidak membuat akun atau undangan otomatis. Setelah pembayaran dan data pelanggan dikonfirmasi, admin yang berwenang membuat atau memilih akun, lalu menetapkan:

1. pemilik undangan (`invitations.user_id` tetap menunjuk ke akun pemilik);
2. tema yang dipesan dan, bila ada permintaan sah, perubahan tema oleh admin;
3. layanan per undangan (`self_service` atau `full_service`);
4. admin penanggung jawab untuk kedua layanan (mekanisme penugasan, termasuk opsi `managed_by`, menunggu rancangan dan persetujuan 9.1);
5. status pesanan, pembayaran, masa aktif, persetujuan dan catatan revisi.

Usulan: admin yang menerima pesanan baru menjadi penanggung jawab awal. Hanya super admin dapat mengalihkan penugasan atau menangani pesanan tanpa pengelola. Setelah pengalihan, admin lama kehilangan akses tanpa mengganti pemilik. Satu pelanggan dapat memiliki dua undangan dengan pengelola dan layanan berbeda. Menangani satu undangan tidak membuka undangan lain milik pelanggan tersebut. Editor mempertahankan dashboard dan profil lama tanpa tambahan akses pesanan. Jangan menebak penugasan undangan lama dari `user_id`.

#### Aturan batas server

- Gunakan pemeriksaan kombinasi `active user`, role, kepemilikan pelanggan, penugasan admin dan layanan pada setiap endpoint, bukan pemeriksaan tampilan.
- Terapkan cakupan yang sama pada daftar, statistik, detail, pratinjau serta data turunan milik undangan. Periksa pembayaran, masa aktif dan batas paket sebelum memberi akses sesuai 9.4. Sampai pemisahan akses siap, jangan membuka route admin kepada pelanggan.
- Jangan memperluas `isEditor()` menjadi akses admin secara implisit. Kemampuan edit harus eksplisit per undangan dan per tugas.
- Jangan menganggap `user_id` sebagai `managed_by`; pemilik dan pengelola adalah dua konsep berbeda.
- Jangan memindahkan atau menghapus `invitations.user_id` sebelum pemetaan undangan lama, rencana nullability dan strategi rollback disetujui pada Task 9.1 atau task migrasi terkait.
- Log tindakan admin yang mengubah pemilik, layanan, tema, status pembayaran, persetujuan, publikasi atau penghapusan untuk kebutuhan audit Phase 11.

**Verifikasi 8.1:** Matriks dicocokkan dengan `PRODUCT.md`, `User`, `RoleMiddleware`, `CheckInvitationOwner`, `InvitationController`, `DashboardController`, route admin, route pratinjau dan rencana Phase 9–11. Pemeriksaan dokumentasi saja. Belum ada role `customer`, kolom baru, policy, perubahan middleware, endpoint pesanan atau migrasi.

### 8.2: Pembuatan akun pelanggan

Migrasi `2026_12_27_000002_add_customer_role_to_users.php` menambahkan `customer` pada enum `users.role` tanpa mengubah tiga role lama atau default `admin`. Rollback ditolak bila pelanggan masih ada. Jalankan migrasi sebelum menggunakan formulir pada database tujuan. `User::isCustomer()` dan label Pelanggan terpisah dari hierarki staf.

Admin dan super admin aktif membuka **Tambah Pelanggan** (`GET /admin/customers/create`, `POST /admin/customers`). Nama dan email unik wajib, telepon opsional. Server menetapkan role pelanggan, kata sandi acak yang di-hash dan status nonaktif. Tidak ada email, undangan atau pesanan otomatis. Akun pelanggan tidak dikelola melalui formulir staf lama. Aktivasi dan registrasi publik menunggu 8.3, pemisahan kepemilikan menunggu 8.4.

**Verifikasi 8.2:** `CustomerAccountTest` 4/4 (76 asersi, SQLite `:memory:`), termasuk data staf sebelum/sesudah migrasi, rollback, input tidak valid, duplikasi, pembatasan role dan akun nonaktif. Regresi terarah 55/55 (1.396 asersi). SQL MySQL diperiksa melalui simulasi grammar saja, bukan eksekusi pada MySQL. Route dan middleware diperiksa. Build Vite berhasil dengan peringatan lama `@import`. Edge Headless pada HTML Blade sintetis 375 x 800 dan 1440 x 800: formulir tanpa luapan horizontal dan tautan menu terjangkau. Detector UI `[]`, `git diff --check` lulus.

### 8.3: Aktivasi dan pemulihan

Setelah pesanan siap, kirim tautan secara manual dari Tambah Pelanggan. Admin biasa hanya untuk pelanggan yang dibuat dalam sesi admin tersebut; super admin dapat mengirim ulang lintas sesi. Hanya pelanggan nonaktif yang belum terverifikasi. URL bertanda tangan dan token broker Laravel berlaku 60 menit, diganti saat dikirim ulang dan dihapus setelah kata sandi dikonfirmasi. GET tidak mengaktifkan akun. Login dan pemulihan hanya untuk akun aktif. GET/POST registrasi publik dinonaktifkan. Form akun terpisah dari layout undangan tamu.

**Verifikasi 8.3:** CustomerActivationTest, CustomerAccountTest, RegistrationTest dan PasswordResetTest 12/12 (124 asersi, SQLite `:memory:`), termasuk kedaluwarsa, pengiriman ulang, aktivasi, login dan pemulihan. Route aktivasi, build Vite dan `git diff --check` lulus. Notifikasi simulasi, bukan SMTP nyata. Pastikan konfigurasi email dan URL aplikasi benar sebelum digunakan. Migrasi 8.2 belum dijalankan pada MySQL.

### 8.4: Kepemilikan dan cakupan pengelola

`user_id` tetap pemilik. `Invitation::accessibleTo()` memisahkan hak pemilik lama dari penugasan eksplisit per ID undangan, ID pelanggan dan ID admin di `config/invitation_managers.php` (kosong secara default). Tidak ada penugasan otomatis. Pengelola tidak dapat menghapus undangan pelanggan. Super admin dapat mengakses semua undangan. Editor tetap hanya pada dashboard/profil lama. Pelanggan melihat statistik dan pratinjau sendiri tanpa endpoint admin. Daftar, detail, data tamu dan tujuan pemindahan mengikuti cakupan yang sama. Binding turunan memeriksa relasi induk, termasuk `musics`. Tema yang digunakan tidak dapat dihapus melalui controller. Penyimpanan penugasan di database, layanan dan pemetaan lama tetap menunggu 9.1; belum ada UI penugasan.

**Verifikasi 8.4:** InvitationAccessTest, InvitationTemplateAvailabilityTest dan MusicUploadTest 27/27 (954 asersi). Dua undangan satu pelanggan, pembatasan pengelola, pengalihan, perubahan pemilik, regresi template dan audio HTTP 206 lulus. Middleware pratinjau dan `git diff --check` diperiksa.

### 8.5: Pengujian akses

Pengujian mencakup anonim, akun aktif/nonaktif, pelanggan pemilik dan bukan pemilik, editor, admin ditugaskan atau tidak, pengalihan dan super admin. Periksa dashboard, jumlah tamu, pratinjau, perubahan tamu lintas undangan, relasi acara, cerita, galeri, hadiah, musik, perlindungan tema terpakai dan penolakan pemulihan setelah akun dinonaktifkan. Tes logout, super admin dan editor lama kembali dijalankan dengan akun uji.

**Verifikasi 8.5:** PHPUnit akun dan akses 24/24 (218 asersi), regresi 55/55 (1.396 asersi), total 79/79 (1.614 asersi, SQLite `:memory:`). Node 20/20. Edge Headless dengan Blade sintetis dan bundle lokal: form admin, aktivasi, lupa kata sandi dan reset pada 375 x 800 serta 1440 x 800, 8/8 tanpa luapan horizontal, tombol 46-48 px. Detector `[]`, build Vite lulus dengan peringatan lama `@import`, `git diff --check` lulus. Bukan uji SMTP, login browser langsung atau MySQL. Tidak ada migrasi tambahan pada 8.3-8.5.

## Phase 9: Aturan Buat Sendiri dan Terima Beres

**Hasil:** Izin mengikuti layanan setiap undangan, bukan satu pengaturan untuk seluruh akun.

- [x] **9.1** Rancang dan minta persetujuan migrasi `service_type`, termasuk pemetaan pesanan lama dan kebutuhan `managed_by`.
- [x] **9.2** Terapkan penyimpanan layanan per undangan dan pertahankan pemilik, template serta URL lama.
- [x] **9.3** Batasi pembuatan undangan, perubahan template, layanan dan ketentuan pesanan pada admin berwenang di server.
- [x] **9.4** Terapkan izin edit konten dan publikasi sesuai layanan, status pembayaran, masa aktif dan batas paket.
- [x] **9.5** Uji kedua layanan pada satu akun, termasuk pembatasan perubahan tema dan akses pratinjau pribadi.

### 9.1: Rancangan layanan dan penanggung jawab per undangan

**Keputusan 27 Desember 2026:** pengguna menyetujui rancangan dua kolom `service_type` dan `managed_by` dengan `user_id` tetap sebagai pemilik. Kedua kolom baru untuk data lama dimulai dengan `NULL` sampai dikonfirmasi. Persetujuan ini tidak mencakup implementasi 9.2 atau eksekusi migrasi pada MySQL.

**Tujuan:** satu pelanggan dapat memiliki dua undangan dengan layanan dan admin berbeda. Simpan keputusan pesanan pada `invitations`, bukan pada akun atau tema. Pilihan dari katalog/WhatsApp hanya bahan konfirmasi, bukan perintah untuk menulis data. Tidak perlu tabel pesanan baru untuk tahap ini.

| Kolom | Usulan | Arti dan batas |
|---|---|---|
| `user_id` | Pertahankan FK lama ke `users.id`, nullable, `ON DELETE SET NULL` | Pemilik, bukan penanggung jawab. Jangan ubah ID pemilik lama. |
| `service_type` | Tambah enum nullable, default `NULL`: `self_service`, `full_service` | Buat Sendiri atau Terima Beres. `NULL` berarti belum dipetakan, bukan layanan ketiga. |
| `managed_by` | Tambah `foreignId` nullable, default `NULL`, indeks dan FK ke `users.id` dengan `ON DELETE SET NULL` | Satu admin penanggung jawab untuk kedua jenis layanan. Penghapusan admin tidak menghapus undangan atau mengganti pemilik. |

**Pesanan baru:** wajib memilih layanan dan pemilik ber-role `customer` secara eksplisit, termasuk pelanggan yang masih menunggu aktivasi. Admin penerima menjadi pengelola awal dari identitas sesi, bukan input klien. Super admin dapat memilih admin aktif atau membiarkan pesanan belum ditugaskan. Hanya super admin yang dapat mengalihkan atau mencabut penugasan. FK tidak memeriksa role/status: server harus memeriksanya pada penetapan dan setiap akses. Jangan memberikan hak pengelola bila pemilik kosong/bukan pelanggan atau admin tidak aktif/tidak lagi ber-role `admin`. Perubahan pemilik harus mengosongkan penugasan atau menetapkannya kembali secara eksplisit dalam transaksi yang sama. Tidak ada akses otomatis ke undangan lain dari pemilik yang sama.

**Pemetaan data lama:** migrasi skema saja, tanpa pembaruan massal. Kedua kolom baru awalnya `NULL`. Jangan menebak dari `user_id`, tema, harga, `is_paid` (pernah diisi `true` otomatis), publikasi atau isi undangan.

| Kondisi | Perlakuan |
|---|---|
| Milik staf lama | Pertahankan akses lama sesuai role dan kepemilikan, bukan penugasan tersirat. Jangan otomatis mengubah staf menjadi pelanggan. |
| Milik pelanggan | Pertahankan statistik dan pratinjau pemilik. Tidak ada hak edit/publikasi baru selama layanan belum dikonfirmasi. |
| Tanpa pemilik atau tanpa pengelola | Jangan menunjuk akun pengganti. Hanya super admin menangani pemetaan atau penugasan yang belum jelas; hak pemilik yang sah tetap berlaku. |
| Ada penugasan eksplisit di konfigurasi lingkungan | Cocokkan ID undangan, pemilik pelanggan dan admin aktif. Tinjau dan setujui daftar sebelum menyalin penugasan. Bila tidak cocok, hentikan peralihan dan laporkan, jangan menebak atau menimpa. |

Super admin meninjau bukti pesanan per undangan sebelum mengisi layanan. Jika bukti belum cukup, biarkan `NULL`. Buat Sendiri: pelanggan mengisi dan menerbitkan sesuai paket. Terima Beres: admin mengisi dan menerbitkan setelah persetujuan pelanggan. `managed_by` bukan izin publikasi. Aturan server rinci mengikuti 9.3-9.4. Migrasi tidak mengubah status aktif, pembayaran, tanggal, kuota, tema, slug, token, konten, pengaturan atau akses tamu yang sudah terbit.

**Urutan penerapan yang diusulkan (belum dijalankan):**

1. Pada 9.2, buat migrasi tambahan, jangan ubah migrasi lama. Uji SQLite terisolasi dan MySQL uji. Sebelum penerapan pada database berisi data, minta izin terpisah, periksa status migrasi termasuk role pelanggan 8.2, cadangan yang dapat dipulihkan, jumlah baris, relasi serta daftar penugasan per lingkungan. Jadwalkan perubahan tabel karena DDL MySQL dapat mengunci tabel dan tidak selalu dapat dibatalkan secara transaksional.
2. Tambah kedua kolom sebelum kode baru membacanya. Bekukan perubahan penugasan saat rekonsiliasi. `config/invitation_managers.php` kosong di repositori, belum tentu kosong di lingkungan lain. Setelah penugasan terkonfirmasi cocok, alihkan `Invitation::accessibleTo()` ke database sebagai satu-satunya sumber. Jangan gabungkan dengan konfigurasi lama karena akses yang sudah dicabut bisa kembali.
3. Bandingkan ID dan seluruh nilai lama sebelum/sesudah, termasuk `updated_at`, relasi tamu, RSVP, ucapan, musik dan pengaturan. Uji dua layanan pada satu pemilik dengan admin berbeda, akses lama, `NULL`, pergantian pemilik/admin, admin nonaktif/dihapus, penolakan nilai invalid, serta URL pratinjau dan tautan tamu sintetis. Jangan membuka tautan tamu nyata.

**Rollback:** utamakan mengembalikan kode tanpa membuang kolom. Sebelum kembali ke kode lama, hentikan penulisan dan rekonsiliasi penugasan terbaru agar konfigurasi lama tidak memulihkan akses yang telah dicabut. `down()` harus menolak bila salah satu kolom masih berisi data. Jika keduanya kosong dan rollback disetujui, lepaskan FK dan indeks baru sebelum menghapus kedua kolom. Bila sudah terisi, simpan dan verifikasi pemetaan per ID serta ajukan rencana pemulihan terpisah; jangan mengosongkan data otomatis.

**Verifikasi 9.1:** rancangan dicocokkan dengan `PRODUCT.md`, migrasi pembentukan dan penambahan kolom `invitations`, `Invitation::accessibleTo()`, `InvitationController::store()`, `config/invitation_managers.php`, `config/catalog.php` dan `CatalogController`. `git diff --check` lulus. Pemeriksaan dokumentasi saja, tanpa migrasi, pengujian runtime atau akses data pelanggan.

### 9.2: Penyimpanan layanan dan pengelola

Migrasi `2026_12_27_000003_add_service_and_manager_to_invitations.php` menambahkan enum `service_type` dan FK berindeks `managed_by` sesuai 9.1, tanpa mengisi data lama. Penghapusan admin menghasilkan `SET NULL`. Rollback ditolak jika salah satu kolom berisi data. SQLite menggunakan FK langsung pada kolom baru agar tabel induk yang berisi data tidak perlu dibangun ulang.

`Invitation::manager()` terpisah dari `user()`. Penyimpanan melalui model memeriksa pelanggan dan admin aktif saat menetapkan pengelola, serta mengosongkan penugasan saat pemilik berubah. `accessibleTo()` hanya membaca penugasan dari database; sebelum kolom tersedia, akses kepemilikan lama tetap berjalan. Konfigurasi sementara kosong di repositori dan tidak lagi memberi izin. Jika lingkungan lain memiliki konfigurasi, bekukan dan cocokkan penugasan sebelum beralih sesuai 9.1. Tidak ada impor otomatis. Pembatasan input pesanan dan izin layanan tetap pada 9.3-9.4.

**Verifikasi 9.2:** SQLite `:memory:` 29/29 (270 asersi) untuk penyimpanan, akses dan akun; regresi 55/55 (1.396 asersi), total 84/84 (1.666 asersi). Perbandingan delapan tabel sintetis mencakup kolom lama, pemilik, tema, slug, token, RSVP, ucapan, pengaturan dan musik. URL pratinjau dan tamu sintetis tetap berfungsi. Dua layanan, pengalihan dan pencabutan pengelola, penolakan nilai salah serta kedua kondisi rollback diuji. MySQL 8.0.30 pada instans sementara terpisah dengan tabel induk minimal dan migrasi undangan asli: preservasi baris, indeks, enum, penolakan rollback, `SET NULL` dan rollback kosong lulus. Instans dihentikan. Lint empat file PHP dan `git diff --check` lulus. Migrasi 8.2 dan 9.2 belum diterapkan pada database aplikasi `wedding_invitation`.

### 9.3: Pengaturan pesanan oleh admin

Pembuatan draf mewajibkan pelanggan, layanan, tema tersedia dan kuota eksplisit. Admin biasa memilih pelanggan dari sesi pembuatannya atau yang sudah ditangani; server menetapkan admin tersebut sebagai pengelola. Super admin dapat memilih seluruh pelanggan dan menetapkan atau mencabut admin aktif. Form perubahan tidak menerima penggantian pemilik atau `published_at`. Pembayaran tidak lagi otomatis lunas. Pengubahan judul, desain atau layanan pesanan terpetakan mengembalikan status ke draf. Pemetaan layanan pertama untuk undangan pelanggan lama dibatasi ke super admin. Tanpa migrasi 9.2, pembuatan pesanan ditolak.

**Verifikasi 9.3:** InvitationOrderTest 2/2 (38 asersi), InvitationTemplateAvailabilityTest dan InvitationAccessTest 29/29 (1.000 asersi), SQLite terisolasi. Build berhasil dengan peringatan lama `@import`; `git diff --check` lulus.

### 9.4: Izin konten, persetujuan dan publikasi

Pesanan terpetakan harus aktif, lunas, belum kedaluwarsa dan dalam `max_guests` saat mengedit, menyetujui atau menerbitkan. Tanpa `expired_at` tidak ada tanggal akhir. Penambahan dan pemindahan tamu memeriksa kapasitas tujuan di dalam transaksi. Tidak ada kuota media atau harga baru yang diasumsikan. Buat Sendiri: hanya pemilik pelanggan melalui route konten non-admin dan publikasi. Terima Beres: admin dalam cakupan mengedit dan menerbitkan setelah pemilik menyetujui revisi saat ini. Perubahan konten berhasil mengembalikan pesanan ke draf dan membatalkan persetujuan. `settings` menyimpan `content_revision` dan `publication_approval`. Dashboard menampilkan tindakan pelanggan untuk undangan terbaru. Editor pelanggan lengkap dan alur revisi tetap Phase 10.

Halaman tamu, jalur publik dan API respons untuk layanan terpetakan memerlukan publikasi, status aktif, pembayaran dan masa berlaku. Pratinjau pribadi tetap terpisah. `service_type = NULL` mempertahankan tautan lama dan akses editor staf lama tanpa memberi izin baru kepada pelanggan. Tidak ada perubahan skema atau migrasi MySQL aplikasi pada 9.3-9.4.

**Verifikasi 9.4:** InvitationPublicationTest 3/3 (55 asersi), termasuk revisi kedaluwarsa, validasi gagal tanpa kehilangan persetujuan, draf, kuota, pembayaran dan masa aktif. Gabungan pesanan, publikasi, akun, akses dan penyimpanan 34/34 (363 asersi), regresi 55/55 (1.396 asersi), total 89/89 (1.759 asersi) SQLite `:memory:`. Node 20/20; build Vite lulus dengan peringatan lama `@import`; detector `[]`; `git diff --check` lulus. Edge Headless Blade sintetis 8/8: buat, edit, detail admin dan dashboard pada 375 x 800 dan 1440 x 800 tanpa luapan horizontal, kontrol layanan/pengelola dan tindakan pelanggan 44-46 px. Bukan pengujian login browser langsung.

### 9.5: Dua layanan dalam satu akun

Satu pelanggan sintetis memiliki Minang Premium (Buat Sendiri) dan Elegant White (Terima Beres) dengan admin berbeda. Tes memeriksa tindakan dashboard, pratinjau pribadi tanpa aktivitas tamu, pembatasan perubahan tema dan ketentuan, serta izin edit, persetujuan revisi dan publikasi. Perubahan satu undangan tidak mengubah data, tautan, tamu atau status undangan lainnya. Pembayaran, status aktif, kedaluwarsa dan kuota diuji per undangan.

**Verifikasi 9.5:** `InvitationMixedServicesTest` 4/4 (84 asersi), pesanan dan akses 34/34 (363 asersi), regresi 55/55 (1.396 asersi). Total PHPUnit terarah 93/93 (1.843 asersi), SQLite `:memory:`. Node 20/20, lint PHP dan `git diff --check` lulus. Tes HTTP Laravel dengan data sintetis, bukan login browser atau MySQL aplikasi. Tidak ada perubahan kode aplikasi. Phase 9 selesai.

## Phase 10: Dashboard dan ruang kerja undangan

**Hasil:** Admin dan pelanggan memilih undangan sekali. Saat berpindah dari editor ke daftar tamu, membagikan tautan atau memeriksa RSVP, mereka tetap bekerja pada pasangan yang sama. Pekerjaan berulang seperti menambahkan ratusan nama tidak memerlukan satu formulir per orang.

**Status:** 21/21 selesai (10.1–10.21). Saat Phase 10 ditutup: 90/110 (81,82%), sebelum penambahan LP.1 dan DEMO.1. Progres terkini tercantum di awal dokumen.

**Urutan:** audit 10.6, rancangan 10.1, fondasi 10.7–10.9, tamu dan distribusi 10.10–10.15, editor 10.16–10.19, integrasi 10.2–10.4, lalu uji dashboard 10.5. Setelah persetujuan masing-masing, 10.20 merapikan navigasi admin dan 10.21 menutup Phase 10 dengan uji transisi sintetis serta regresi gabungan.

### Pembagian halaman

| Halaman | Tujuan | Batas tanggung jawab |
|---|---|---|
| Dashboard | Cari undangan, lihat status dan lanjutkan pekerjaan terakhir. | Admin melihat pesanan dalam cakupan izinnya. Pelanggan hanya melihat miliknya. Jika hanya ada satu undangan, sediakan akses langsung. |
| Ruang kerja | Ringkasan, Edit Undangan, Daftar Tamu, Bagikan, RSVP & Ucapan, Pengaturan. | Tampilkan nama pasangan dan pemilih undangan secara konsisten. Jangan meminta pengguna memilih pasangan lagi di dalam form. |
| Editor | Mengisi konten dan memeriksa hasilnya. | Navigasi bagian menggantikan sidebar global selama mengedit. Sediakan jalan kembali ke ruang kerja tanpa kehilangan konteks. |

Gunakan pratinjau pribadi Phase 6, izin Phase 8 dan aturan layanan Phase 9. Phase 11 menangani pesanan, pembayaran, pemberian akses dan persetujuan oleh admin. Jangan membuat sistem login, pemeriksaan izin atau pemutar musik kedua. Pengaturan paket dan tema bukan hak pelanggan.

### Hasil untuk pelanggan

- [x] **10.1** Rancang ringkasan pesanan, pemilihan undangan milik sendiri, status, masa aktif dan template terkunci.
- [x] **10.2** Sediakan editor konten, progres kelengkapan, pratinjau dan publikasi untuk Buat Sendiri.
- [x] **10.3** Sediakan pratinjau, permintaan revisi dan persetujuan untuk Terima Beres tanpa editor konten.
- [x] **10.4** Hubungkan fitur tamu, distribusi, RSVP, ucapan dan statistik dari 10.10–10.15 ke kedua layanan. Sediakan kontak admin.
- [x] **10.5** Uji dashboard ponsel dan desktop, termasuk perpindahan antarundangan dengan layanan berbeda.

**Status/verifikasi 10.5:** selesai. Edge Headless pada 375, 768, 1024 dan 1440 × 800 memakai HTML Laravel dari SQLite memori, aset build lokal dan data sintetis. Tangkapan layar ponsel dan desktop diperiksa; kartu satu/dua kolom. Navigasi dashboard → Buat Sendiri Minang Premium tanpa tamu → editor → kembali ke dashboard → Terima Beres Elegant White → daftar dan panel tambah, serta halaman distribusi, impor dan respons. Tidak ada luapan horizontal pada dokumen/main yang diukur. Fokus Tab terlihat, menu tertutup tidak menerima fokus. Tinggi kontrol utama yang terlihat atau label sentuh minimal 44 px. Pemilihan massal diuji dengan sentuhan emulasi 375/768 dan klik desktop. Pergantian bagian acara mengubah URL, dialog menampilkan pratinjau 375/390 dan 1280 px. Tidak ada exception JS pada pemeriksaan akhir. HTTPS eksternal diblokir; font jarak jauh, perangkat fisik dan pengiriman nyata tidak diuji. Penulisan dan isolasi diuji via PHPUnit, bukan server browser statis.

**Regresi akhir:** PHPUnit terarah 124/124 (2.309 asersi), Node 22/22 `.js` dan 2/2 `.mjs`, lint PHP, Blade `view:cache`, 18 route workspace, `git diff --check` dan Impeccable `[]`. Konflik rename cache Blade Windows saat uji paralel tidak muncul pada pengulangan terpisah. `npm run build -- --no-emptyOutDir` lulus dengan peringatan lama urutan `@import` pada app.css:7. Tanpa penerapan migrasi MySQL aplikasi, perubahan dependensi atau template tamu.

**Verifikasi 10.2:** selesai. `InvitationWorkspaceTest`, `InvitationEditorTest`, `InvitationPublicationTest` dan `InvitationMixedServicesTest` memeriksa progres nama, waktu dan lokasi, editor pemilik Buat Sendiri, pratinjau privat dan publikasi sesuai batas pesanan. Progres informatif, bukan aturan paket baru.

**Verifikasi 10.3:** selesai. Pelanggan Terima Beres meninjau dan mengirim catatan terakhir (terenkripsi dalam settings), tanpa editor. `InvitationWorkspaceTest` memeriksa izin, batas, pencabutan persetujuan dan penolakan revisi kedaluwarsa; publikasi tetap oleh admin setelah persetujuan. Tidak ada riwayat revisi atau pengiriman eksternal otomatis.

**Verifikasi 10.4:** selesai. `WorkspaceDistributionTest`, `InvitationWorkspaceGuestTest` dan `InvitationWorkspaceTest` memeriksa navigasi, data dan aksi per undangan, statistik serta kontak dari konfigurasi katalog atau arahan ke percakapan awal. Status pengiriman hanya membaca `is_sent`/`sent_at`. Regresi integrasi termasuk 10.2–10.4: 124/124 tes PHPUnit terarah, 2.309 asersi, SQLite `:memory:`. Bukan seluruh suite historis.

### Rancangan 10.1: Ringkasan dan pemilihan undangan

**Tujuan:** pelanggan dapat mengenali pesanan, memilih undangan yang akan dikerjakan, dan memahami tindakan yang tersedia tanpa mengubah layanan, pembayaran, paket, atau template. Dashboard menampilkan seluruh undangan dalam cakupan pengguna, bukan hanya lima terbaru. Jika hanya ada satu undangan, sediakan jalan langsung ke undangan itu; jika lebih dari satu, setiap kartu menjadi pilihan eksplisit. Ruang kerja yang dipilih selanjutnya dipertahankan melalui URL dan navigasi per undangan pada 10.9. Jangan menyimpan pilihan lintas akun atau menerima ID pilihan tanpa pemeriksaan cakupan server.

**Isi kartu/ringkasan:** nama pasangan jika data tersedia, judul pesanan sebagai fallback, gambar dan nama template yang ditetapkan, layanan Buat Sendiri/Terima Beres, status pembayaran, status undangan/publikasi, jumlah tamu dibanding batas `max_guests`, serta masa aktif. Nama pelanggan atau tanggal pernikahan tidak boleh direka ketika data kosong. Harga dan nama paket tidak ditampilkan sampai nilai resminya ditetapkan. Tautan pratinjau tetap privat dan menggunakan URL undangan yang sudah ada.

**Status yang diturunkan dari data:** tampilkan pembayaran belum dikonfirmasi/lunas dari `is_paid`; status operasional dari `is_active`; dan penerbitan sebagai belum terbit, menunggu persetujuan pelanggan, disetujui menunggu admin, atau sudah terbit berdasarkan `published_at`, `service_type` dan `hasOwnerApproval()`. Bila masa berlaku lewat atau jumlah tamu melebihi kuota, jelaskan sebab tindakan publikasi/edit tidak tersedia. Kuota tepat penuh hanya mencegah penambahan tamu (9.4). Status tidak boleh disimpulkan dari teks atau aksi pengguna. `service_type = NULL` ditampilkan sebagai layanan lama/belum dipetakan dan arahkan ke admin; jangan menebak layanan dari template atau konten. Ringkasan bukan bukti pembayaran dan tidak menggantikan pemeriksaan izin server.

**Masa aktif:** tampilkan tanggal/waktu `expired_at` dalam timezone aplikasi jika diisi; nilai null ditulis sebagai tanpa batas waktu yang ditetapkan. Jangan menghitung tanggal baru atau mencampur status akun aktif dengan masa aktif pesanan. Jika pesanan tidak aktif atau kedaluwarsa, tetap tampilkan ringkasan dan alasan akses/tindakan yang dibatasi, tanpa mengubah pesanan otomatis.

**Template terkunci:** pelanggan hanya melihat nama/preview template yang ditetapkan dan tidak memperoleh kontrol ganti template. Perubahan hanya lewat admin berwenang menurut 9.3; penolakan tetap ditegakkan server, bukan sekadar menyembunyikan kontrol. Harga, layanan, pembayaran, kuota dan masa aktif juga hanya-baca bagi pelanggan. Admin hanya melihat pesanan dalam cakupan izinnya; tindakan admin yang mengubah ketentuan tetap mengikuti izin yang sudah ditetapkan.

**Aksesibilitas dan responsif:** kartu dapat dipilih dengan tautan bernama jelas dan fokus keyboard terlihat. Pada layar sempit susun satu kolom; pada layar lebar boleh memakai kisi tanpa mengubah urutan informasi atau bobot visual. Status harus memiliki teks, bukan warna saja. Jangan menambah ikon emoji bawaan. Pola visual implementasi tetap menunggu rancangan UI 10.7.

**Batas task:** ini rancangan data dan perilaku dashboard/ringkasan saja. Pemilih persisten serta route workspace, editor, progres kelengkapan, permintaan revisi, fitur tamu, dan implementasi visual bukan bagian 10.1 dan tetap mengikuti task Phase 10 berikutnya. Tidak ada perubahan database atau penambahan status pesanan baru.

**Verifikasi 10.1:** rancangan dicocokkan dengan `PRODUCT.md`, dashboard/controller yang ada, cakupan `Invitation::accessibleTo()`, aturan `withinOrderLimits()`/`hasOwnerApproval()` dan Task 9.3–9.5. Rancangan dokumentasi saja; belum mengubah perilaku aplikasi, UI, route atau database.

### Audit dan fondasi admin

- [x] **10.6** Petakan seluruh halaman admin, fitur, hak akses dan langkah kerja saat ini. Catat berapa kali pengguna harus memilih ulang pasangan, berpindah halaman atau mengulang input. Tentukan fitur yang dipertahankan, digabung atau diusulkan untuk dihapus, tanpa menghapusnya saat audit.
- [x] **10.7** Buat rancangan desktop dan ponsel untuk dashboard, ruang kerja dan editor. Bandingkan tampilan terang netral beraksen bronze dengan penyempurnaan tema gelap saat ini. Minta persetujuan visual sebelum implementasi. Desain admin tidak mengubah tampilan undangan tamu.
- [x] **10.8** Siapkan layout dan komponen Blade bersama: navigasi mobile, tabel, form berlabel, tombol, panel tambah/edit, keadaan kosong, indikator proses dan satu notifikasi per aksi. Tampilkan kesalahan pada kolom terkait dengan fokus keyboard yang jelas.
- [x] **10.9** Terapkan dashboard dan ruang kerja per undangan. Gunakan konteks URL, misalnya `/admin/invitations/{invitation}/guests`. Periksa hak akses dan hubungan data dengan undangan di server pada setiap aksi. Pertahankan bagian aktif, pencarian dan filter saat menyimpan, memuat ulang atau kembali.

**Verifikasi lanjutan 10.9:** selesai. Pencarian judul/mempelai dalam cakupan akun, urutan `created_at DESC, id DESC`, gambar template dan tindakan masing-masing layanan sudah diuji. Role editor tetap di dashboard lama. `InvitationWorkspaceGuestTest` memeriksa pemisahan query dan input serta retensi halaman; `InvitationEditorTest` memeriksa bagian aktif setelah simpan dan validasi.

**Audit 10.6:** `dashboard` menggabungkan statistik seluruh undangan yang dapat diakses dan membatasi kartu terbaru ke lima; pelanggan hanya mendapat pratinjau/tindakan publikasi. Admin membuka `admin.invitations.index` lalu detail untuk mengedit ketentuan dan konten di tab yang sama; editor konten saat ini berupa tab memanjang dengan beberapa operasi terpisah. Daftar tamu berada di `admin.guests.index`, memilih undangan melalui filter global, lalu membuka halaman terpisah untuk tambah/edit/detail. Route tamu global hanya untuk admin/super admin. Pelanggan memiliki route tulis konten berbasis ID undangan dan pratinjau pribadi, tetapi belum punya halaman editor atau daftar tamu ber-konteks. Beberapa kali pindah halaman: admin dari sidebar ke daftar undangan lalu detail (dua perpindahan setelah dashboard); pengelolaan tamu global memerlukan buka Tamu, memilih filter undangan, lalu tindakan/halaman yang dituju; pelanggan hanya dapat membuka dashboard dan pratinjau, tanpa jalan mengedit. Angka ini merupakan audit route/UI, bukan pengukuran pengguna nyata. Pertahankan data, fitur dan route lama selama migrasi. Jangan hapus fungsi global admin tanpa persetujuan.

**Rancangan visual 10.7:** dibandingkan opsi terang netral/bronze dengan penyempurnaan tema gelap existing. Mengikuti instruksi mempertahankan UI yang sudah ada, pilih in-world refinement: latar gelap, aksen marun-emas, heading serif, isi sans-serif, panel `glass-card`, dan ikon SVG tema. Struktur dashboard memakai satu kolom pada ponsel dan kisi pada layar lebar; editor menjadi navigasi bagian dengan area kerja yang dapat ditumpuk sebelum breakpoint besar. Tidak mengganti sistem visual dan tidak menyentuh template undangan tamu. Keputusan visual terbatas pada perpanjangan pola existing, bukan persetujuan redesign.

**Verifikasi 10.6–10.7:** audit dicocokkan dengan `php artisan route:list --path=admin`, `--path=dashboard`, `--path=invitations`, `DashboardController`, `GuestController`, Blade undangan/tamu dan middleware isi. Rancangan responsif mempertahankan pola existing; tidak ada implementasi visual atau penghapusan fitur pada langkah audit ini.

**Verifikasi 10.8:** komponen Blade bersama tersedia untuk header undangan, navigasi workspace, label status, kolom berlabel dengan error per kolom, tombol dengan fokus/disabled, panel, tabel, empty state, ringkasan validasi dan indikator proses. Seluruh Blade lolos `php artisan view:cache`; layout workspace memakai shell admin existing. Pemakaian dan render visual tetap diperiksa di akhir Phase 10.

**Verifikasi 10.9:** dashboard menampilkan daftar undangan yang terjangkau dalam halaman 12 kartu dan tautan konteks `/workspace/invitations/{invitation}`; ada ringkasan layanan/template/pembayaran/status publikasi/kuota/masa aktif dan tautan pratinjau privat. Route workspace memeriksa `user.active`, role dan `invitation.owner`; editor tambahan memeriksa `canEditContent()`. Memperbaiki grouping `Invitation::accessibleTo()` agar filter ID tidak tertembus oleh kondisi OR admin; regresi `InvitationWorkspaceTest` memastikan admin pemilik undangan lama tidak dapat membaca pesanan pelanggan yang tidak ditugaskan. Tes workspace/akses 7/7 (107 asersi), SQLite `:memory:`; view cache dan daftar route lulus. Tidak ada migrasi.

### Prioritas: daftar tamu dan distribusi

**Alur utama:** pilih undangan → Daftar Tamu → tempel daftar → periksa hasil → simpan sekaligus → bagikan. Pengguna tidak wajib memiliki file Excel atau nomor WhatsApp. `GuestController::import()` saat ini baru menerima array sederhana dan belum terhubung ke route atau UI. Evaluasi sebelum digunakan kembali, bukan langsung membuka endpoint lama.

- [x] **10.10** Sediakan pencarian, filter kategori dan status RSVP, jumlah tamu serta sisa kuota. Tambah dan edit lewat panel di halaman yang sama. Nama wajib, nomor WhatsApp opsional, kategori dapat memakai nilai bawaan. Sediakan **Simpan & Tambah Lagi** tanpa memilih ulang pasangan.

**Verifikasi 10.10:** panel menggunakan daftar yang sama, kategori bawaan teman, status tautan hanya dibaca. `InvitationWorkspaceGuestTest` dan `InvitationWorkspaceTest` 10/10 (190 asersi), akses dan layanan campuran 8/8 (162 asersi) pada SQLite sintetis. Cakupan: dua layanan, peran, binding tamu, filter RSVP terpisah dari status tautan, halaman, token, kuota, validasi dan hapus beserta RSVP. Ucapan dan log memakai FK SET NULL. Redirect global kembali tanpa filter dari badan form.

- [x] **10.11** Terima tempelan satu nama per baris dari WhatsApp atau Notes dan beberapa kolom dari Excel atau Google Sheets. Sediakan kategori default untuk satu kelompok. Bersihkan spasi dan baris kosong, pertahankan nama asli dan normalisasi nomor tanpa kehilangan nol awal.

**Verifikasi 10.11, status selesai:** `GuestImportTest::test_paste_names_and_sheet_cells_without_writing` lulus (11 asersi, SQLite `:memory:`). Tempelan sintetis campuran CRLF/tab, nama berkoma, kategori bawaan dan per baris, spasi, nomor lokal dan internasional diperiksa tanpa menulis tamu.

- [x] **10.12** Tampilkan hasil pemeriksaan sebelum menyimpan: jumlah valid, kemungkinan ganda, baris bermasalah dan sisa kuota. Periksa duplikasi di dalam daftar dan terhadap tamu undangan aktif. Izinkan koreksi, lewati baris atau konfirmasi dua orang bernama sama. Membatalkan tidak menulis data.

**Verifikasi 10.12, status selesai:** `GuestImportTest --filter test_re` lulus (2 tes, 19 asersi, SQLite `:memory:`). Dua undangan sintetis, nama dan nomor ganda, nama kosong, nomor/kategori salah, kuota, tautan batal, koreksi, lewati dan konfirmasi diperiksa tanpa penambahan tamu. Tes HTTP, bukan klik browser.

- [x] **10.13** Simpan hanya baris yang dikonfirmasi. Validasi ulang izin, data dan kuota di server saat menyimpan. Cegah duplikasi akibat klik ganda atau pengiriman ulang. Pastikan setiap tamu baru mendapat token unik dan tautan lama tetap berlaku. Laporkan jumlah tersimpan dan dilewati, lalu tawarkan **Bagikan Undangan**.

**Verifikasi 10.13, status selesai:** `GuestImportTest --filter test_store` lulus (3 tes, 35 asersi, SQLite `:memory:`). Pengiriman ulang berurutan, 500 nama melalui satu bidang JSON, token unik, tautan lama, akses ditolak, kuota dan duplikasi yang berubah, data tidak valid, jumlah hasil serta URL Bagikan diuji. Kunci cache per pengguna/undangan/batch dan transaksi tanpa skema baru; belum ada uji konkurensi lintas proses.

- [x] **10.14** Tambahkan impor CSV/XLSX dengan contoh berkas yang dapat diunduh. Gunakan pemeriksaan dan konfirmasi yang sama dengan tempel massal. Uji nama berkoma, karakter Indonesia, nomor dengan nol awal dan kolom kosong.

**Verifikasi 10.14, status selesai:** `GuestImportTest --filter test_file` lulus (3 tes, 32 asersi, SQLite `:memory:`). Contoh CSV dan XLSX sintetis diunduh lalu diunggah kembali, diperiksa tanpa penulisan tamu dan dikonfirmasi melalui alur tempelan. Nama berkoma, karakter UTF-8, nol awal, kolom kosong, CSV titik koma, duplikasi, berkas rusak dan dua sumber sekaligus diuji. Bukan uji aplikasi Excel langsung.

**Uji tambahan 10.13:** kegagalan insert kedua pada SQLite memori membatalkan seluruh transaksi, mengembalikan pilihan untuk koreksi dan mengizinkan percobaan ulang batch yang sama. Setelah percobaan ulang ada tepat dua tamu.

- [x] **10.15** Sediakan salin tautan dan buka WhatsApp per tamu dengan pratinjau pesan berisi nama tamu, pasangan dan URL personal. Untuk pilihan massal, sediakan salin tautan, ubah kategori, ekspor dan hapus dengan konfirmasi jumlah serta dampaknya. Tampilkan RSVP, ucapan dan statistik undangan aktif. Membuka WhatsApp bukan bukti pesan terkirim.

**Status dan verifikasi 10.15:** selesai. Bagikan Undangan mendukung pratinjau, WhatsApp tanpa penandaan terkirim, salin dengan alternatif manual dan aksi terkonfirmasi untuk maksimal 50 tamu per halaman. RSVP, ucapan dan statistik dibatasi ke undangan terpilih. `WorkspaceDistributionTest` dan `InvitationWorkspaceTest` lulus saat diuji ulang (12 tes, 171 asersi, SQLite `:memory:`); sebelumnya Windows menolak penggantian berkas Blade sementara pada tes editor. `node --test tests/js/workspace-distribution.test.js` lulus 2/2 dengan simulasi clipboard dan konfirmasi. Lint PHP, daftar route dan detektor Impeccable lulus. Data sintetis saja, tanpa pengiriman, kunjungan tautan tamu, build atau `view:cache`. Cek manual di browser masih diperlukan: bandingkan pratinjau daftar/detail, batalkan aksi massal dan cocokkan statistik dua undangan uji.

### Editor dan halaman admin lainnya

- [x] **10.16** Pisahkan Blade editor per bagian. Gunakan navigasi vertikal, form fleksibel dan pratinjau 360–400 px bila ruang mencukupi. Pada layar sempit gunakan pemilih bagian dan pratinjau layar penuh. Pertahankan bagian aktif setelah simpan, buka bagian yang gagal validasi dan peringatkan bila ada perubahan belum disimpan.

**Status/verifikasi 10.16:** Selesai. Partial per bagian, navigasi vertikal atau pemilih, kolom pratinjau 390 px pada layar lebar dan menu admin lipat khusus editor. `InvitationEditorTest::test_10_16` (SQLite sintetis) memeriksa bagian dan isian setelah redirect gagal/berhasil serta pemisahan pengaturan admin. `tests/js/invitation-editor.test.mjs` menguji pembatalan pindah dan simpan form lain. Ukuran aktual dan sentuhan belum diuji di browser pada task ini.

- [x] **10.17** Integrasikan pratinjau Phase 6 tanpa tamu pertama. Sediakan pilihan ukuran ponsel/desktop dan perbarui setelah simpan. Uji undangan tanpa tamu dan pastikan pratinjau tidak mencatat kunjungan atau respons nyata.

**Status/verifikasi 10.17:** Selesai. Ponsel, desktop 1280 px dan layar penuh memakai `invitations.preview`. `InvitationEditorTest::test_10_17` lulus: isi berubah setelah simpan, tanpa tamu, log kunjungan, RSVP atau ucapan. Tes Node mengonfirmasi sinyal muat ulang setelah unggahan berhasil, termasuk percobaan ulang.

- [x] **10.18** Sederhanakan form mempelai, acara, cerita dan hadiah. Buka kolom tambahan saat diperlukan, ringkas acara yang tidak diedit, sediakan alamat serta tautan peta, dan izinkan koreksi cerita atau rekening tanpa menghapus lalu membuat ulang.

**Status/verifikasi 10.18:** Selesai. Form memakai bagian lipat, ringkasan acara dan koreksi langsung. `InvitationEditorTest::test_10_18` lulus untuk alamat/peta, isolasi nilai gagal pada satu cerita, pembaruan ID yang sama tanpa kehilangan foto lokal atau QR, serta penolakan baris undangan lain.

- [x] **10.19** Dukung pemilihan beberapa foto sekaligus, status per file, coba ulang kegagalan, pengurutan dan hapus terpilih dengan konfirmasi. Tampilkan lagu aktif lebih dahulu dan izinkan pergantian tanpa menghapus lagu lama. Pertahankan volume, detik mulai dan pratinjau audio per lagu.

**Status/verifikasi 10.19:** Selesai. Dua tes `InvitationEditorTest::test_10_19` lulus dengan penyimpanan palsu, validasi JSON, kembali ke draf hanya setelah sukses, urut/hapus terpilih terisolasi dan pergantian lagu tanpa mengubah pengaturan masing-masing. Simulasi Node: 20 foto, 1 gagal, 21 permintaan setelah mencoba ulang hanya yang gagal. Gabungan 10.16–10.19: `InvitationEditorTest` 5/5 (97 asersi), bersama regresi workspace, akses, publikasi, musik dan template 45/45 (1.280 asersi); Node 2/2. Tidak menjalankan build atau `view:cache` pada task editor.
- [x] **10.20** Terapkan pola navigasi dan komponen bersama ke halaman admin lain hasil audit, termasuk pengelolaan pengguna. Pisahkan menu global dari tindakan per undangan. Pertahankan akses lama selama transisi sampai penggantinya teruji; jangan menghapus fitur tanpa persetujuan.

**Status/verifikasi 10.20:** selesai. Menu global memisahkan pengelolaan undangan, semua tamu dan tema dari akun internal, pembuatan pelanggan serta administrasi staf khusus super admin. Tautan ruang kerja hanya pada konteks undangan terkait. Tabel responsif, panel akun, status, tombol, validasi dan tampilan kosong memakai komponen bersama. Detail pengguna, staf dan tema tersedia pada route lama. Tanpa perubahan controller, route, hak akses, data atau dependensi.

`AdminNavigationTest` 2/2 (60 asersi) memeriksa tautan lama dan baru, formulir, validasi, peran serta pemisahan pelanggan. Gabungan PHPUnit terarah SQLite memori 126/126 (2.369 asersi), Node 24/24. Edge Headless dengan data sintetis: 11 halaman × 375/768/1024/1440 px tanpa luapan dokumen, konten utama atau tabel; buka menu dan Escape mengembalikan fokus pada 375/768. Tangkapan daftar pengguna ponsel/desktop dan form edit ponsel diperiksa. Blade, lint tes, Impeccable `[]`, build Vite tanpa mengosongkan output dan `git diff --check` lulus. Peringatan lama `@import` app.css:7 tetap ada. Bukan uji migrasi 10.21.

**Catatan terpisah:** aturan lama hapus akun sendiri berbeda antara Pengguna dan Admin dan staf. Evaluasi kebijakan akun perlu persetujuan terpisah, bukan perubahan navigasi ini.

- [x] **10.21** Uji alur lengkap dan migrasi bertahap dengan data sintetis. Bandingkan langkah sebelum/sesudah, cek isolasi dua undangan, kuota, pengiriman ulang, dan kompatibilitas URL, token, konten, media, pengaturan musik, RSVP serta ucapan lama.

**Status/verifikasi 10.21:** selesai tanpa perubahan kode produksi. `WorkspaceTransitionTest` (2 tes, 94 asersi) menurunkan dan menerapkan ulang migrasi layanan di SQLite `:memory:`. Data lama tetap belum dipetakan hingga super admin menetapkan layanan dan pengelola. Pemetaan mengembalikan undangan ke draf: tautan tamu mengembalikan 404 hingga persetujuan pelanggan dan publikasi ulang. Setelah terbit, URL dan token lama berfungsi kembali; konten, referensi dan isi berkas uji, volume/detik mulai musik, pengaturan galeri, RSVP dan ucapan tetap sama. Route admin lama yang diuji tetap dapat diakses admin berwenang.

Satu akun mengelola dua undangan uji: pelanggan mengedit dan menerbitkan Buat Sendiri; pada Terima Beres pelanggan meminta revisi dan menyetujui hasil, lalu admin menerbitkan. Impor mengisi tepat 100 tempat, menolak batch lintas undangan, konfirmasi ulang batch yang sama dan tamu ke-101. Membuka ulang pesan personal menampilkan URL/token tamu yang sama tanpa menandai terkirim, membuat aktivitas baru atau mengubah undangan lain. `GuestImportTest` memeriksa penandaan masalah sebelum simpan, koreksi, serta validasi ulang kuota saat simpan. `InvitationEditorTest` memeriksa bagian editor tetap aktif pada respons gagal validasi dan setelah simpan, serta pratinjau privat tanpa tamu baru.

| Alur | Sebelum (audit kode lama) | Sesudah (data sintetis) |
|---|---|---|
| Dashboard ke undangan/editor | Dashboard berisi statistik dan pintasan pratinjau; editor lewat daftar/detail admin. | Satu aktivasi dari kartu ke ruang kerja, satu lagi ke editor Buat Sendiri. |
| Editor ke daftar tamu | Kembali ke daftar tamu global dan pilih ulang undangan. | Satu aktivasi; ID undangan tetap sama. |
| Menambahkan 100 nama | Jalur manual mengisi formulir per tamu. | Satu tempelan, periksa dan konfirmasi. |
| Pesan WhatsApp personal | Buka detail tamu terlebih dahulu. | Satu aktivasi dari daftar; nama dan URL tamu terpilih terverifikasi. |
| Galeri | Input unggah satu berkas. | Satu pemilihan sintetis 20 foto; hanya berkas gagal dicoba ulang. |
| Pratinjau | Tautan dan iframe sudah tersedia. | Dialog ponsel/desktop satu aktivasi; layar penuh tetap tersedia. |

Edge Headless lulus pada 375/768 px dengan sentuhan emulasi, dan 1024/1440 px dengan fokus programatik dan Enter. Dialog, alur editor ke tamu, 100 baris dan konfirmasinya, nama ganda, nomor salah, kelebihan kuota, serialisasi koreksi tanpa kehilangan baris lain, unggahan 20+1, serta tautan WhatsApp yang dicegat diperiksa. Perbandingan bukan pengukuran waktu pelanggan. Browser memakai HTML Laravel sintetis, unggahan dimock dan WhatsApp tidak dibuka; penulisan diuji dengan PHPUnit. Tidak ada uji perangkat fisik, decoding media fixture migrasi, atau migrasi MySQL aplikasi.

Regresi terarah: PHPUnit 128/128 (2.463 asersi), Node 24/24, lint tes, `view:cache`, 18 route workspace dan `git diff --check` lulus. Build Vite tidak diulang karena tidak ada perubahan aset/UI pada 10.21. Temuan lama di luar cakupan: accessor `Event::getMapsEmbedAttribute()` gagal saat serialisasi model; uji preservasi membandingkan nilai mentah tersimpan tanpa mengubah accessor. Migrasi MySQL aplikasi 8.2 dan 9.2 tetap memerlukan persetujuan terpisah, pemeriksaan status, cadangan yang dapat dipulihkan dan verifikasi preservasi.

### Target penerimaan

Target berikut tetap menjadi acuan. Bukti dan batas pengujian pada lebar 375, 768, 1024 dan 1440 px dicatat pada verifikasi 10.21 di atas.

| Skenario | Target |
|---|---|
| Melanjutkan pekerjaan dari dashboard | Buka undangan terakhir dalam maksimal dua klik. Tidak memilih ulang pasangan saat pindah dari editor ke tamu. |
| Menambahkan 100 nama valid dalam batas kuota | Satu kali tempel, periksa dan konfirmasi. Tidak perlu membuka 100 form. |
| Daftar berisi nama sama, nomor salah atau melebihi kuota | Masalah terlihat sebelum simpan. Koreksi tidak menghilangkan baris lain dan kuota tidak terlampaui. |
| Membagikan tautan | Buka WhatsApp dalam maksimal dua klik dari daftar tamu. Nama dan token selalu milik tamu yang dipilih. |
| Menambahkan 20 foto sesuai batas paket | Satu kali pilih berkas. Kegagalan satu foto tidak mengharuskan unggah ulang foto yang berhasil. |
| Memeriksa hasil edit | Pratinjau satu klik tanpa membuat tamu. Setelah simpan atau gagal validasi, bagian terkait tetap terbuka. |

**Usulan lanjutan di luar hitungan:** edit tamu seperti spreadsheet, simpan otomatis, tema terang/gelap yang dapat dipilih, serta pengiriman WhatsApp massal melalui layanan resmi. Evaluasi setelah alur utama teruji. Pertahankan Laravel, Blade, Tailwind dan Alpine.js sebagai dasar; tidak ada keputusan menambah framework pada tahap ini.

## Tambahan: Beranda publik dan navigasi

**Status:** 1/1 selesai. Opsi B disetujui terpisah dari Phase 11.

- [x] **LP.1** Jadikan `/` beranda publik dengan akses katalog, demo, layanan, fitur, cara memesan, FAQ dan konsultasi bila nomor WhatsApp valid.

**Verifikasi:** `home` menampilkan beranda untuk pengunjung maupun pengguna yang sudah masuk, dengan Masuk atau Dashboard sesuai sesi. Dua sampul pertama mengikuti urutan tema aktif yang didukung katalog. Identitas di header katalog kembali ke beranda. Tidak ada harga atau nomor rekaan, registrasi otomatis, perubahan template tamu, dependensi atau skema. Pengguna melaporkan migrasi 8.2 dan 9.2 berstatus `Ran` (batch 3 dan 4) setelah penutupan Phase 10; bukan hasil migrasi atau pemeriksaan preservasi pada LP.1.

PHPUnit terarah 41/41 (1.140 asersi) mencakup beranda, katalog, demo, ketersediaan template dan autentikasi. Edge Headless 375/768/1024/1440 px: tanpa luapan horizontal, gambar termuat, fokus Tab terlihat, target tautan dan FAQ minimal 44 px tinggi, navigasi FAQ dan buka jawaban berhasil. Tangkapan 375 dan 1440 px diperiksa. HTTP 200 pada `/`, `/katalog`, dua demo dan dua halaman layanan melalui Artisan di port 8000. Lint, Blade, detektor Impeccable `[]` dan build Vite lulus dengan peringatan lama `@import` pada app.css:7. Tidak mengirim WhatsApp atau menguji perangkat fisik.

## Tambahan: Foto demo per template

**Status:** 1/1 selesai untuk penyesuaian foto lokal. Perubahan simulasi RSVP dan ucapan tidak termasuk.

- [x] **DEMO.1** Sesuaikan sampul, potret, empat cerita fiktif dan galeri kedua demo dengan foto yang disediakan. Perbarui gambar katalog dan beranda dari tangkapan demo 800 × 1000.

**Verifikasi:** 22 sumber tetap di `storage/app/demo-source/`. Delapan pasangan berkas cerita/galeri identik berdasarkan hash, sehingga tiap tema memakai tujuh WebP unik (Minang 883.166 byte, Elegant White 377.830 byte). Edge Headless pada 375, 768, 800, 1024 dan 1440 px memuat seluruh gambar demo setelah pemuatan gambar malas dipicu, tanpa luapan horizontal atau URL foto lintas tema. Kedua tangkapan sampul ditinjau. PHPUnit terarah 48/48 (1.387 asersi) termasuk isolasi demo, katalog, template dan pratinjau. Lint PHP lulus. Tidak ada perubahan skema, template tamu atau data pelanggan. Sumber dan izin penggunaan komersial perlu dikonfirmasi sebelum publikasi produksi.

## Pemeliharaan UI: Mode terang dan gelap

Di luar hitungan task roadmap. Pilihan tema di header disimpan di `localStorage` untuk beranda, katalog, autentikasi, dashboard, admin, ruang kerja dan editor. Mode awal terang. Template, demo dan isi pratinjau tidak memuat sakelar tema antarmuka.

- Edge dengan data sintetis: 43 halaman pada 360 dan 1440 piksel dalam dua mode (172 kombinasi), tanpa luapan horizontal. Pilihan bertahan setelah muat ulang dan navigasi. Kedua demo dan pratinjau terisolasi. Dialog ponsel, desktop dan tutup lulus.
- Build Vite, kompilasi Blade dan 24 tes JavaScript lulus, termasuk simulasi 20 foto dengan satu percobaan ulang. Vite memperingatkan urutan `@import` di `resources/css/app.css`.
- PHPUnit: 142/145 lulus. Tiga tes `EmailVerificationTest` terhenti karena `UserFactory::unverified()` tidak tersedia. Regresi PHP belum sepenuhnya lulus.

## Phase 11: Pengelolaan pesanan admin

**Status:** 5/5 selesai (11.1–11.5).

**Hasil:** Admin dapat memproses pesanan WhatsApp sampai aktivasi dan publikasi tanpa checkout otomatis.

- [x] **11.1** Rancang form pesanan untuk akun baru atau lama, pilihan tema, layanan, harga, masa aktif dan kuota.
- [x] **11.2** Validasi ketersediaan tema, hak paket gratis atau premium, dan konfirmasi pembayaran sebelum memberikan akses.
- [x] **11.3** Hubungkan undangan dengan akun pelanggan, tetapkan tema dan layanan, lalu kirim akses yang sesuai.
- [x] **11.4** Kelola bahan, revisi, persetujuan dan publikasi Terima Beres. Dukung bantuan admin bagi pelanggan tanpa login.
- [x] **11.5** Uji kedua alur pesanan sampai distribusi, termasuk permintaan perubahan tema melalui admin tanpa kehilangan data.

### 11.1: Form pesanan admin

Pilih pelanggan dalam cakupan admin atau buat akun nonaktif terlebih dahulu. Form kembali dengan akun baru terpilih tanpa mengirim akses. Harga referensi mengikuti tema dan layanan di katalog, bukan nilai transaksi tersimpan. Harga yang belum ditetapkan tidak berarti gratis. Lengkapi judul, kuota, masa aktif dan status pesanan, lalu simpan sebagai draf.

Verifikasi: 42 tes terkait lulus (1.262 asersi), build Vite dan kompilasi Blade berhasil. Edge 360 dan 1440 piksel, terang dan gelap: perubahan harga kedua layanan dan kondisi tanpa harga diperiksa dengan konfigurasi sintetis. Validasi hak paket dan pembayaran lanjutan tetap di 11.2.

### 11.2–11.5: Pemrosesan dan verifikasi

**11.2:** Paket desain per undangan (`settings.design_package`): Gratis hanya untuk tema nonpremium, Premium untuk kedua jenis. Pesanan lama tanpa nilai paket mengikuti desain yang sudah ditetapkan. Pembayaran layanan tetap dikonfirmasi manual untuk kedua paket. Pengiriman akses memeriksa pemilik, layanan, status aktif, pembayaran, masa berlaku, kuota, paket dan ketersediaan tema. Pratinjau pribadi tetap terpisah sesuai 9.4.

**11.3:** Di detail pesanan yang siap, kirim tautan aktivasi untuk akun baru atau tautan ruang kerja untuk akun aktif. Aktivasi memeriksa kembali pesanan yang terikat pada URL bertanda tangan. Tautan aktivasi lama tanpa parameter pesanan perlu dikirim ulang. Form aktivasi berdasarkan email juga memerlukan pesanan siap dalam cakupan admin.

**11.4:** Ruang kerja Terima Beres menampilkan 10 catatan bahan dan keputusan terbaru. Berkas tetap dikirim melalui percakapan pemesanan dan dimasukkan admin lewat editor. Hanya admin yang ditugaskan dapat mencatat keputusan eksternal pelanggan dengan konfirmasi eksplisit. Teks terenkripsi, pencatat, waktu, pemilik dan versi tercatat. Bahan baru, revisi dan perubahan konten membatalkan persetujuan. Publikasi tetap tindakan terpisah.

**11.5:** Tes HTTP SQLite sintetis kedua layanan mencakup akses, pengisian, persetujuan, publikasi, distribusi, pergantian Elegant White ke Minang Premium oleh admin, draf dan penerbitan ulang. Data pasangan, tamu, tautan, RSVP, ucapan dan kunjungan tetap sama. Permintaan perubahan tema disampaikan melalui percakapan pemesanan. Notifikasi disimulasikan dan URL WhatsApp diperiksa tanpa pengiriman nyata.

Regresi PHP 151/151 (2.686 asersi), termasuk tiga tes verifikasi email setelah penambahan state `unverified()` pada factory. Node 24/24, build Vite, kompilasi Blade dan `git diff --check` lulus. Edge sintetis: 44 halaman pada 360 dan 1440 piksel dalam dua mode (176 kombinasi), tanpa luapan horizontal, termasuk kontrol konfirmasi admin.

## Phase 12: Variasi warna

**Hasil:** Dua template menyediakan delapan pilihan visual tanpa menggandakan folder template.

**Status:** 13/13 selesai (12.1–12.13), termasuk enam task tambahan untuk pemilihan warna sebelum pemesanan.

- [x] **12.1** Audit penggunaan variabel CSS.
- [x] **12.2** Tentukan cara menyimpan variasi warna per template dan pilihan per undangan.
- [x] **12.3** Buat variasi Minang Premium: Maroon Gold, Emerald Gold, Navy Gold, Black Gold.
- [x] **12.4** Buat variasi Elegant White: Ivory Champagne, White Silver, Cream Brown, White Sage.
- [x] **12.5** Batasi pilihan varian pada tema yang ditetapkan. Buat Sendiri mengikuti izin paket, Terima Beres melalui admin.
- [x] **12.6** Tampilkan perubahan warna dalam pratinjau langsung.
- [x] **12.7** Uji keterbacaan, izin penyimpanan, dan warna bawaan jika varian tidak cocok setelah admin mengganti tema.

**12.1–12.4:** Minang memakai warna tetap pada songket, gradasi, lapisan foto, navigasi dan latar bagian. Elegant White sudah memakai variabel untuk kertas, teks dan kontrol. CSS masing-masing template kini memakai `data-variant`, dengan prioritas palet valid, variabel tema terfilter (`Theme::css_variables`), lalu nilai desain. `config/invitation-colors.php` membatasi pilihan per slug; entri pertama (Maroon Gold atau Ivory Champagne) berlaku untuk undangan tanpa pilihan atau dengan nilai tidak cocok. Pilihan disimpan per undangan di `settings.color_variant` (grup `design`), tanpa migrasi atau duplikasi template.

**12.5–12.6:** Asumsi izin Buat Sendiri: pemilik Premium dapat memilih, Gratis memakai bawaan. Terima Beres melalui admin yang ditugaskan atau super admin. Server memeriksa ulang akses, batas pesanan dan varian dalam transaksi. Pergantian tema atau layanan dan penurunan ke Gratis untuk Buat Sendiri membersihkan pilihan. Perubahan tampilan membatalkan persetujuan dan mengembalikan undangan ke draf. Pratinjau dan simpan warna yang sama tidak mengubah publikasi. Radio memperbarui iframe tanpa muat ulang; parameter `variant` hanya berlaku di pratinjau privat yang berizin. Mode UI tetap terpisah.

**12.7:** PHPUnit 154/154 (2.803 asersi) termasuk izin, isolasi, batas pesanan, perubahan paket, pergantian tema, persetujuan dan tautan tamu. Node 25/25, lint PHP, Blade, build Vite dan Impeccable `[]` lulus. Edge Headless: 3 editor × 4 warna × 2 lebar (360/1440) × 2 mode = 48/48. Keyboard, fokus, dialog ponsel/desktop, tombol simpan, warna aktual, tanpa muat ulang atau luapan halaman; kembali ke warna awal membersihkan status perubahan pada 12/12 skenario. Kontras minimum sampel render: form terang 5,58:1, gelap 7,00:1, sampul Minang 6,59:1 dan Elegant White 6,33:1. HTML sintetis tanpa foto dan font eksternal; pengujian warna lapisan foto dan placeholder melalui perhitungan terpisah, bukan audit semua foto atau perangkat fisik. Penulisan diuji lewat HTTP Laravel dengan SQLite memori.

### 12.8–12.13: Warna di katalog dan pemesanan

- [x] **12.8** Tampilkan empat pilihan warna bernama pada setiap kartu katalog.
- [x] **12.9** Ganti gambar sampul kartu sesuai warna pilihan.
- [x] **12.10** Izinkan pengunjung mengganti warna langsung di demo tanpa login.
- [x] **12.11** Pertahankan pilihan sampai halaman layanan, ringkasan dan pesan WhatsApp.
- [x] **12.12** Tambahkan pilihan warna awal pada pembuatan pesanan admin.
- [x] **12.13** Uji alur katalog sampai undangan diterbitkan.

**12.8–12.10:** Kontrol radio dengan nama, indikator pilihan dan target 44 piksel memperbarui sampul, tautan dan warna demo tanpa memuat ulang halaman. Enam WebP 800 × 1000 dibuat dengan penyesuaian warna selektif dari sampul asli. Dua `preview.webp` bawaan tetap utuh. Demo menggunakan palet CSS template dan tidak mengubah undangan pelanggan.

**12.11–12.12:** Parameter `variant` diperiksa terhadap daftar tema saat membuka demo, memilih layanan dan membentuk pesan. Filter katalog tetap dibawa. Harga dan nomor WhatsApp diperiksa ulang; bila belum tersedia, nama warna tetap tercantum dalam draf yang dapat disalin. Admin mencocokkan warna secara manual saat membuat pesanan. Buat Sendiri Gratis hanya menerima bawaan, Premium dan Terima Beres dapat memilih keempat warna. Server menolak varian lintas tema dan perubahan melalui form edit pesanan. Setelah pembuatan, aturan editor 12.5 berlaku.

**12.13:** PHPUnit 156/156 (2.997 asersi) mencakup delapan warna × dua layanan, isi URL WhatsApp, penolakan input tidak valid, pembuatan draf, penerbitan dan tampilan tamu. Node 25/25, lint PHP, sintaks JS, kompilasi Blade, build Vite dan Impeccable `[]` lulus. Edge Headless: katalog, dua demo, layanan dan form admin pada 360/1440 piksel dalam mode terang/gelap (20 kombinasi), termasuk navigasi keyboard, kesesuaian gambar dan tautan serta batas paket, tanpa luapan horizontal. HTML sintetis dengan aset lokal; penulisan melalui tes HTTP SQLite memori, tanpa pengiriman WhatsApp atau uji perangkat fisik.

## Fase AN: Animasi dan ornamen setelah Phase 12

**Hasil yang dituju:** Minang Premium dan Elegant White memiliki gerakan khas pada latar, pembukaan dan saat menggulir. Pertahankan komposisi sampul, urutan konten, fungsi undangan dan empat varian warna tiap template. Ikuti [Standar animasi dan ornamen template](standar-animasi-template.md) untuk rancangan, batas teknis dan pemeriksaan.

**Status:** 12/12 selesai. AN.1–AN.6 dan AN.7–AN.12 disetujui dan dikerjakan berurutan. Phase 13 menunggu persetujuan per subtask.

### Dasar bersama

- [x] **AN.1** Audit animasi, ornamen, observer dan alur pembukaan yang sudah aktif. Catat tampilan dan performa awal, efek yang dipertahankan serta mekanisme jeda dan pengurangan gerak. Audit saja, tanpa perubahan kode.

### Minang Premium: Royal Minangkabau

- [x] **AN.2** Siapkan ornamen SVG Minang untuk sudut, pembatas dan bingkai. Tinjau motif Pucuak Rabuang dan Itiak Pulang Patang bersama songket dan siluet Rumah Gadang.
- [x] **AN.3** Tambahkan debu emas berjatuhan dan kilau terbatas. Selaraskan dengan partikel yang sudah ada, batasi gerak songket dan sediakan jeda efek latar.
- [x] **AN.4** Rancang transisi Buka Undangan seperti tirai adat terbuka, diikuti hero, nama dan tanggal tanpa mengubah potongan foto atau menunda interaksi.
- [x] **AN.5** Atur gerak saat menggulir per bagian aktif, termasuk profil berpasangan, garis cerita emas, galeri dan penutup. Pertahankan navigasi dan formulir.
- [x] **AN.6** Uji Maroon Gold, Emerald Gold, Navy Gold dan Black Gold, termasuk tanpa foto, nama panjang, kedua alias lama, jeda dan pengurangan gerak.

#### Hasil Minang Premium

**AN.1:** Acuan demo Edge Headless 375 dan 1440 px: 41 animasi berjalan setelah pembukaan, termasuk 36 partikel pada countdown dan penutup. Cerita dan acara semula menunggu event `reveal` agar terlihat. Pertahankan potongan foto, songket, navigasi dan satu inisialisasi Alpine. Prioritas: satu lapisan partikel, jeda, konten terlihat tanpa observer dan pemutaran musik dari klik.

**AN.2–AN.3:** Dua SVG orisinal berversi menafsirkan pucuk bambu dan barisan itik sebagai ornamen sudut dan pembatas, bukan replika ukiran adat. Bingkai mengikuti foto yang tersedia. Debu tepi layar memakai 12 partikel di bawah 768 px dan 24 di layar lebih lebar. Warna benang mengikuti `data-variant`. Jeda animasi terpisah dari audio dan timer. Efek latar berhenti ketika tab tersembunyi dan gerakan dekoratif dihilangkan pada `prefers-reduced-motion: reduce`.

**AN.4–AN.5:** Tirai songket terbuka sekali, nama, kutipan dan tanggal tampil bertahap hingga 1,6 detik. Fokus berpindah ke ringkasan; musik opsional dipanggil langsung dari interaksi pengguna. Satu observer mengatur kilau dan gerak masuk per elemen tanpa menyembunyikan konten bila tidak tersedia. Garis cerita mengikuti gulir jika `animation-timeline: view()` didukung, selain itu statis. Edge mencatat 20 elemen berbeda bergerak sekali saat gulir cepat dan balik. Siluet Rumah Gadang berada di antara tombol kembali dan navigasi.

**AN.6:** Edge 19/19 skenario sintetis: empat palet pada 375, 768, 1024 dan 1440 px, ditambah tiga tampilan 320 px (alias emas tanpa foto dan nama panjang dengan gerak dikurangi, alias hijau tanpa observer dan efek dijeda, pratinjau pribadi). Diperiksa fokus, keyboard, jeda, perubahan preferensi gerak, navigasi, pembukaan galeri bila tersedia dan luapan horizontal. CSS dan JS tema tanpa SVG bertambah dari 9.418 menjadi 16.412 byte. Animasi aktif di hero menjadi 13/25 termasuk garis berbasis gulir. Sampel gulir 2 detik sebelum/sesudah: jeda frame di atas 50 ms 11/5 pada 375 px dan 1/1 pada 1440 px. Hasil emulasi bervariasi, bukan tolok ukur perangkat fisik. Font eksternal diblokir, tanpa audio atau tautan tamu nyata.

PHPUnit terarah 47/47 (1.239 asersi), Node 25/25, kompilasi Blade, sintaks JS, SVG, build Vite, Impeccable dan `git diff --check` lulus. Suite penuh 155/158: dua tes `CatalogTest` dan satu `InvitationOrderTest` gagal karena `Theme::catalogPrices()` di HEAD menghasilkan `Rp. 50.000` sedangkan tes mengharapkan `Rp50.000`. Format harga tidak diubah dalam fase AN.

### Elegant White: The Wedding Letter

- [x] **AN.7** Siapkan ilustrasi botani, pembatas dan bingkai editorial yang menyatu dengan monogram dan ruang kosong surat.
- [x] **AN.8** Tambahkan debu cahaya, kelopak jatuh sesekali dan gerak daun halus pada bagian terpilih. Pertahankan bidang baca polos dan sediakan jeda efek latar.
- [x] **AN.9** Kembangkan transisi lipatan surat yang sudah ada. Pertahankan ringkasan utama dan akses langsung ke Detail Acara serta RSVP bila aktif.
- [x] **AN.10** Atur gerak saat menggulir per bagian aktif, termasuk garis jadwal, ranting cerita, album dan tanda tangan penutup.
- [x] **AN.11** Uji Ivory Champagne, White Silver, Cream Brown dan White Sage, termasuk tanpa foto atau monogram, nama panjang, jeda dan pengurangan gerak.

#### Hasil Elegant White

**AN.7–AN.8:** SVG orisinal berversi `ornaments/blossom.svg` mengikuti warna palet pada sampul, cerita dan penutup. Bingkai tipis mengikuti foto yang tersedia. Satu lapisan debu dan kelopak di tepi saat sampul, pembuka atau penutup terlihat: 6 partikel hingga 768 px, 12 di atasnya, siklus 12–16 detik. Daun sampul berayun singkat. Jeda 44 × 44 px terpisah dari musik dan hitung mundur. Simulasi `visibilitychange` menghentikan efek tanpa membatalkan jeda manual.

**AN.9–AN.10:** Pembukaan awal memakai lipatan 720 ms dan gerak hero 900 ms, kemudian diganti pada revisi AN.9 di bawah karena kesan membuka surat belum cukup terlihat. Nama, tanggal, lokasi dan pintasan aktif mendahului foto. Tinggi pemilih warna demo diperhitungkan saat membuka dan menavigasi surat. Satu `IntersectionObserver` melepas target setelah masuk. Gulir cepat dan balik mencatat 23 target berbeda sekali masing-masing, termasuk dua garis jadwal dari tengah, bab berhias ranting, profil, album, judul dan tanda tangan. Konten tetap terlihat tanpa observer. Formulir tidak ikut bergeser.

**Revisi AN.9, 30 Desember 2026:** Atas umpan balik pengguna, gerak kop kecil diganti amplop utuh selama 1,6 detik: tutup berputar terbuka, kertas botani bermonogram keluar, kantong amplop turun dan menghilang. Lima elemen dekoratif, tanpa aset atau library baru, tanpa tambahan JavaScript maupun timer. Hanya `transform` dan `opacity` yang dianimasikan; bentuk amplop memakai polygon statis. Efek sekali pakai, tidak menggeser hero, tidak menangkap klik dan tidak menunda fokus, musik atau navigasi. Efek dinonaktifkan ketika animasi dijeda atau gerak dikurangi.

Verifikasi revisi: tahapan 0/550/1.100 ms ditinjau di Edge pada 375, 768, 1024 dan 1440 px; tutup berputar dan kertas naik sekitar 146 px pada sampel 1.100 ms, tanpa replay setelah navigasi. Matriks Elegant White 22/22 tetap lulus termasuk empat palet, tanpa foto, pratinjau, guest sintetis, perubahan reduced motion dan formulir simulasi. Sampel pembukaan 1,8 detik: 108 frame pada 375 px, 107 pada 1440 px, keduanya nol interval di atas 50 ms dan nol animasi amplop tersisa. Ini emulasi, bukan jaminan performa perangkat fisik. PHPUnit terarah 48/48 (1.272 asersi), build aman, sintaks JS, Impeccable dan diff check lulus. Suite penuh tidak diulang untuk revisi ini; tiga kegagalan format harga di bawah tetap catatan sebelumnya. Tidak ada perubahan Phase 13 atau jumlah task.

**AN.11:** Edge Headless 159, 22/22 skenario sintetis: empat palet pada 375, 768, 1024 dan 1440 px serta enam kondisi tambahan (pratinjau 320 px, nama panjang tanpa foto, tanpa pasangan/monogram dan beberapa bagian nonaktif tanpa observer, foto gagal, tamu dengan musik opsional, render `public` langsung). Tidak ada luapan horizontal. Kontras minimum empat warna teks utama pada lembar surat 6,33:1. Diperiksa tangkapan sampul, pembukaan, isi dan penutup, pergantian palet tanpa pemutaran ulang, keyboard, sentuhan pada tombol jeda, fokus, pengurangan gerak awal dan dinamis, navigasi, kalender, galeri dan hitung mundur. Audio ditolak, salin rekening, RSVP gagal lalu berhasil serta ucapan diuji dengan simulasi lokal. Demo tetap tanpa lagu.

**Revisi urutan AN.9, 30 Desember 2026:** Permintaan lanjutan pengguna mengganti perilaku sebelumnya: sampul disembunyikan, hanya amplop tampil di tengah layar selama 1,6 detik, lalu isi ditampilkan dan fokus dipindahkan sesudah `animationend`. Musik tetap dipicu pada klik awal. `animationcancel`, reduced motion, jeda, tab tersembunyi dan CSS animasi tidak tersedia memiliki jalur langsung ke isi; tidak menggunakan timer tambahan. Animasi tidak berulang saat klik ganda atau kembali ke atas. Berlaku untuk demo, preview, guest dan public Elegant White; Minang dan Phase 13 tidak diubah.

Verifikasi urutan baru: Edge empat ukuran 375/768/1024/1440 px membuktikan isi masih `hidden` pada 0/550/1.100 ms dan terlihat setelah selesai, lalu fokus menuju isi. Matriks 22/22 lulus termasuk reduced motion dinamis saat amplop berjalan, gambar gagal dan formulir sintetis. Sampel pembukaan 1,8 detik pada 375 dan 1440 px masing-masing 108 frame, nol interval di atas 50 ms, tanpa animasi amplop tersisa. PHPUnit terarah 48/48 (1.272 asersi), Node 28/28 termasuk tiga tes baru urutan/fallback/penyelesaian, build aman, sintaks JS, Impeccable dan diff check lulus. Pengukuran browser berupa emulasi. Suite penuh tidak diulang; kegagalan harga sebelumnya tetap di luar lingkup.

### Pemeriksaan akhir

- [x] **AN.12** Bandingkan performa dengan AN.1, optimalkan dan uji regresi kedua template sesuai standar. Catat bukti visual, interaksi, aksesibilitas dan keterbatasan pengujian.

**AN.12:** Sampel gulir 2 detik di Edge, sebelum → sesudah (jumlah frame / interval di atas 50 ms). Ukuran CSS + JS tidak termasuk SVG.

| Template | Byte | 375 px | 1440 px |
|---|---:|---:|---:|
| Elegant White | 16.774 → 24.920 | 120/0 → 99/2 | 121/0 → 120/0 |
| Minang Premium | 9.418 → 16.412 | 29/11 → 75/4 | 105/1 → 112/1 |

Gerak lembar dibatasi ke hero dan efek foto ponsel diringankan. Pada 375 px, sampel Elegant White sebelum optimasi 94/4, sesudahnya 99/2, masih lebih lambat dari acuan tanpa efek. Minang tetap 20 target unik, 13/25 animasi aktif di hero dibanding 41 awal. Hasil emulasi bervariasi, bukan pengukuran perangkat fisik. HTML sintetis Laravel dengan SQLite memori, font eksternal diblokir, tanpa audio sungguhan, tautan tamu nyata atau pengiriman eksternal.

Uji akhir Edge: Elegant White 22/22, Minang Premium 19/19 termasuk dua alias, katalog/demo/layanan/form pesanan 20/20 pada mode UI terang dan gelap. PHPUnit terarah 48/48 (1.252 asersi), Node 25/25, Blade, sintaks JS, SVG, build Vite tanpa mengosongkan output, Impeccable dan `git diff --check` lulus. PHPUnit penuh 156/159 (3.019 asersi) dengan tiga kegagalan lama format rupiah: dua `CatalogTest` dan satu `InvitationOrderTest`. Harga dan tes harga tidak diubah.

### Koreksi maps dua tema: mengikuti tautan tersimpan

**30 Desember 2026:** Elegant White dan Minang Premium memakai `App\View\EventMap` untuk sumber iframe per acara dari `maps_url` yang disimpan admin/pelanggan. Tidak ada lagi pencarian pengganti dari nama tempat atau alamat. `maps_embed` lama tidak menimpa tautan utama yang mungkin sudah diperbarui. URL pencarian/koordinat, place ID, CID dan URL embed Google Maps dikonversi dari tautan tersebut; koordinat kamera `@lat,lng` bukan bukti titik tempat. Rute perjalanan dengan beberapa waypoint tidak ditebak sebagai satu lokasi.

Tautan pendek memakai route `/maps/embed` bertanda tangan relatif. Resolver baru dipanggil saat iframe dibuat setelah klik, bukan saat render, pembukaan atau scroll. Pengalihan hanya HTTPS pada host/path Google Maps yang diizinkan, tanpa kredensial/port, maksimal empat permintaan dengan batas koneksi 2 detik dan tiap permintaan 4 detik. Respons upstream di-stream lalu ditutup tanpa membaca konten; hasil dan kegagalan dicache 5 menit. Route dibatasi 30 permintaan/menit per IP. Tidak ada API key, dependensi, perubahan form atau skema database. Hak edit admin/pelanggan tetap mengikuti layanan dan izin editor yang sudah ada.

Jika tautan tidak dapat diurai, timeout atau pengalihan keluar allowlist, iframe menampilkan pesan gagal, bukan lokasi perkiraan. Alamat dan **Buka Google Maps** tetap tersedia untuk tautan asli. Demo menggunakan pencarian wilayah Padang berlabel contoh, bukan lokasi acara nyata.

**Verifikasi:** PHPUnit terarah akhir 67/67 (1.617 asersi), Node 28/28, Edge 16/16 skenario dua tema x demo/preview/guest/public x 375/1440 px. Browser membuktikan nol permintaan maps sebelum klik termasuk setelah undangan dibuka/scroll, Enter membuka/menutup iframe, lokasi kedua terpisah, `aria-expanded`/`aria-controls`, target 44 px dan tanpa overflow horizontal. Google Maps diintersep dengan respons sintetis; server resolver diuji HTTP fake untuk pengalihan, cache, host terlarang, timeout, loop dan batas rate. Layanan Google Maps sungguhan, semua format tautan berbagi, empat palet dan viewport menengah belum diverifikasi dalam koreksi ini. Build `npm run build -- --no-emptyOutDir`, Impeccable dan `git diff --check` lulus. PHPUnit penuh 169/172 (3.254 asersi) sebelum penambahan tes batas rate; hanya tiga kegagalan format rupiah lama di `CatalogTest`/`InvitationOrderTest`, tidak diperbaiki di sini. Tidak membuka tautan tamu/lokasi nyata, tidak commit/push. Progres tetap 122/130; Phase 13 belum dimulai.

### Bantuan isi lokasi dari tautan Google Maps

**30 Desember 2026:** Form acara bersama admin dan pelanggan sekarang menempatkan **Tautan Google Maps** sebelum **Nama tempat** dan **Alamat lengkap**. Setelah input berhenti 500 ms, form mencoba membaca detail tanpa menyimpan acara. Tombol **Baca ulang tautan** tersedia untuk mencoba lagi. Isian tersimpan, koreksi manual dan kolom yang sengaja dikosongkan pengguna tidak ditimpa. Saat tautan berganti, hanya nilai otomatis yang belum dikoreksi yang dibersihkan; respons untuk tautan lama diabaikan. Hasil baru tetap perlu diperiksa lalu disimpan melalui **Simpan acara**.

`App\View\EventMap::details()` menggunakan pemeriksaan pengalihan Google Maps yang sama dengan iframe. Nama dapat dibaca dari path `/maps/place/...`; alamat hanya dari metadata JSON-LD yang eksplisit, bukan tebakan query, koordinat atau reverse geocoding. Jika metadata tidak ada, rusak, ambigu atau terlalu besar, kembalikan detail parsial/kosong dan pertahankan pengisian manual. Tidak mengeksekusi skrip Google, tidak memakai API key, layanan baru, dependensi atau migrasi. Halaman HTML dibatasi 256 KiB, pemindaian metadata dibatasi, waktu baca 4 detik; batas koneksi/pengalihan tetap seperti resolver iframe. Cache detail terpisah 5 menit termasuk hasil kosong.

Endpoint `POST /workspace/invitations/{invitation}/map-details` memerlukan login aktif, cakupan undangan dan `canEditContent()`, dilindungi CSRF serta 20 permintaan/menit per akun. Endpoint hanya membaca dan tidak memakai middleware penulisan konten sehingga tidak membatalkan persetujuan atau publikasi. `bootstrap/app.php` memastikan respons kesalahan route ini JSON. Izin layanan Buat Sendiri/Terima Beres dan penyimpanan acara tidak berubah.

**Verifikasi:** PHPUnit terarah 74/74 (1.694 asersi); Node 37/37, termasuk debounce, respons usang, koreksi selama request, pembatalan dan isolasi antarform. Edge 12/12 untuk editor workspace pelanggan, workspace admin dan editor admin lama x 375/1440 px x UI terang/gelap; paste asli memicu lookup, isian otomatis menandai perubahan belum disimpan, koreksi serta data tersimpan terlindungi, kegagalan mempertahankan tautan, tombol dapat dipakai dengan Enter dan tidak ada overflow horizontal atau penyimpanan implisit. Build tanpa mengosongkan output, Impeccable dan `git diff --check` lulus. PHPUnit penuh 177/180 (3.364 asersi), hanya tiga kegagalan format rupiah lama. Metadata Google dan respons lookup disimulasikan; keberhasilan ekstraksi dari layanan Google Maps sungguhan belum diverifikasi dan tidak dijamin untuk setiap tautan. Tidak membuka lokasi/tamu nyata, tidak commit/push. Progres tetap 122/130 dan Phase 13 belum dimulai.

**Verifikasi lanjutan, 31 Desember 2026:** Setelah koreksi pemilihan metadata, PHPUnit terarah 78/78 (1.702 asersi) dan Node 37/37 lulus. Nama atau alamat dapat diisi terpisah. Judul situs bukan nama tempat. Jika ada beberapa kandidat tempat, termasuk kandidat tanpa alamat, atau nama metadata berbeda dari nama pada tautan, jangan ambil alamat dari metadata tersebut. Nama eksplisit dari tautan tetap tersedia. Pengujian ini memakai respons sintetis; hasil suite penuh di atas mendahului koreksi ini.

### Pemilih titik dan peta tamu, 31 Desember 2026

**Status:** Kode tersedia untuk Elegant White dan Minang Premium. Migrasi belum dijalankan di database utama. Penyempurnaan ini tidak mengubah progres 122/130 (93,85%), AN 12/12 atau Phase 13 0/8.

**Editor:** Di Rangkaian Acara, buka **Pilih titik di peta** atau **Ubah titik di peta**. Masukkan nama/alamat lalu tekan **Cari** atau Enter, klik peta, geser pin, atau pilih **Gunakan lokasi saya**. GPS memerlukan HTTPS (atau localhost) dan izin pengguna. Pencarian tidak berjalan saat mengetik. Hasil terdekat dapat berbeda dari tempat acara: periksa nama dan alamat sebelum **Simpan acara**. Isian tersimpan dan koreksi manual tidak ditimpa. Memilih titik tidak menyimpan acara atau mengubah publikasi. Tempel tautan dan input manual tetap tersedia.

**Tamu:** `EventMap::make()` memakai pasangan koordinat per acara untuk pin dan **Buka Google Maps**. Mengganti tautan membuang pin lama. Tanpa koordinat, pertahankan alur tautan Google Maps tervalidasi dan iframe lama, tanpa menebak lokasi dari alamat. Nama, alamat dan navigasi tetap di luar panel. **Lihat peta di undangan** baru memuat Leaflet dan ubin atau iframe setelah diklik. **Tutup peta** melepas peta. Jika ubin gagal dimuat, tampilkan status singkat dan pertahankan navigasi.

**Aktivasi pada lingkungan tujuan:**

1. Pasang dependensi sesuai lockfile dengan `npm ci` (termasuk Leaflet 1.9.4), lalu `npm run build -- --no-emptyOutDir`. Publikasikan juga berkas JS/CSS `event-map` yang dimuat terpisah.
2. Periksa koneksi, cadangan dan daftar migrasi tertunda dengan `php artisan migrate:status`. Operator menjalankan `php artisan migrate` pada database tujuan sebelum menggunakan editor baru. Migrasi `2026_12_31_000001_add_coordinates_to_events` menambah pasangan opsional `decimal(9,6)` dan memperluas `maps_url` menjadi teks dengan validasi maksimal 4.096 karakter. Tidak perlu seeder atau pengisian ulang acara lama. Sebelum rollback, cadangkan koordinat dan periksa tautan lebih dari 255 karakter karena kolom akan dipersempit kembali.
3. Setel `APP_URL` ke identitas situs yang benar untuk User-Agent, `MAP_GEOCODER_URL` ke basis API kompatibel Nominatim (bawaan `https://nominatim.openstreetmap.org`) dan `MAP_TILE_URL` ke pola ubin (bawaan `https://tile.openstreetmap.org/{z}/{x}/{y}.png`). Perbarui cache konfigurasi bila digunakan. Pertahankan atribusi OpenStreetMap dan sesuaikan atribusi bila penyedia berubah.
4. Gunakan cache atomik bersama antar-worker/server. `POST /workspace/invitations/{invitation}/places` memerlukan hak edit dan CSRF, dibatasi 15 permintaan/menit per akun. Hasil disimpan 24 jam; pencarian dan pencocokan alamat dari titik berbagi batas satu permintaan baru per dua detik untuk seluruh aplikasi. Permintaan terlalu cepat mendapat 429, tanpa percobaan ulang otomatis. Jangan kirim informasi pribadi atau rahasia ke layanan publik. Tinjau [kebijakan Nominatim](https://operations.osmfoundation.org/policies/nominatim/) dan [ubin OSM](https://operations.osmfoundation.org/policies/tiles/), kapasitas, privasi dan biaya sebelum produksi. Gunakan penyedia khusus atau layanan mandiri bila volume atau privasi tidak sesuai layanan publik.

**Verifikasi:** SQLite `:memory:`, PHPUnit terarah 82/82 (1.750 asersi), Node 41/41, Edge 28/28 pada 375 dan 1440 px (12 editor pelanggan/admin terang/gelap, 16 undangan dua tema dalam demo, preview, guest dan public). Diuji pencarian eksplisit, klik/geser, GPS berhasil/ditolak, koreksi manual, pergantian tautan, tanpa simpan otomatis, dua titik berbeda, iframe lama, tanpa permintaan peta sebelum klik, buka-tutup dengan Enter, fokus, kegagalan ubin dan lebar halaman. Build, lint PHP, `view:cache` terisolasi, detektor Impeccable dan `git diff --check` lulus. PHPUnit penuh 185/188 (3.420 asersi); hanya dua `CatalogTest` dan satu `InvitationOrderTest` terkait format rupiah lama gagal. Respons provider, ubin dan GPS disimulasikan, bukan verifikasi layanan nyata.

## Phase 13: Penambahan template

**Hasil:** Koleksi tema bertambah secara bertahap. Sebelum mengerjakan setiap template, pecah menjadi subtask seperti Phase 5 dan minta persetujuan per subtask.

**Aturan wajib:** Terapkan [Standar animasi dan ornamen template](standar-animasi-template.md) sejak penentuan konsep. Masukkan rancangan gerak, aset, pembukaan, efek latar, perilaku saat menggulir dan pengujian ke subtask setiap template. Contoh fase AN bukan desain baku untuk semua tema.

### Acuan lokasi dan maps untuk template berikutnya

**Keputusan pengguna, diperbarui 31 Desember 2026:** Setiap template baru menggunakan pemilih titik bersama di editor dan peta yang bisa dibuka dan ditutup oleh tamu. Acuan implementasi: Elegant White dan Minang Premium. Tidak memulai Phase 13 atau menambah task selesai.

**Editor admin dan pelanggan**

- Sesuai hak edit, sediakan pencarian tempat, klik peta untuk memasang pin, geser pin untuk mengoreksi titik, serta **Gunakan lokasi saya** hanya atas tindakan dan izin pengguna. Tetap dukung tempel tautan Google Maps dan pengisian manual saat GPS, pencarian atau peta tidak tersedia.
- Setelah titik dipilih, coba isi nama tempat dan alamat yang tersedia tanpa menimpa koreksi manual. Jangan mengarang alamat. Pengguna memeriksa hasil sebelum **Simpan acara**; pemilihan titik saja tidak mengubah publikasi.
- Gunakan pasangan `latitude` dan `longitude` opsional per acara. Validasi rentang keduanya. Pin tamu dan tautan navigasi harus merujuk ke titik yang sama. Saat tautan diganti, jangan gunakan koordinat lama untuk tujuan baru. Pertahankan undangan lama yang hanya memiliki `maps_url`.
- Gunakan kembali `EventMap`, `<x-front.event-pin>` dan editor bersama. Leaflet, OpenStreetMap dan Nominatim sudah terintegrasi. Pertahankan atribusi, cache dan pembatasan global; tinjau kebijakan, kapasitas dan biaya sebelum mengganti penyedia.

**Undangan tamu**

- Tempatkan lokasi pada masing-masing acara, bersama tanggal, waktu, nama tempat dan alamat yang terisi. Akad dan resepsi dapat memiliki lokasi berbeda; jangan memakai satu lokasi global untuk semua acara.
- Jika tautan peta tersedia, sediakan tombol berlabel jelas **Buka Google Maps** dengan ikon pin SVG. Buka di aplikasi/situs Google Maps melalui tautan eksternal yang aman. Jika kosong, jangan tampilkan tombol atau bingkai peta kosong.
- Peta **tertutup secara bawaan** tanpa ruang kosong. Nama tempat, alamat dan **Buka Google Maps** tetap terlihat di luar panel. Kontrol **Lihat peta di undangan** membuka peta acara tersebut saja dan berubah menjadi **Tutup peta**. Saat ditutup, lepaskan peta dan pertahankan fokus pada kontrol. Jangan muat library, ubin peta atau iframe sebelum tindakan tamu, termasuk saat menggulir atau setelah pembukaan undangan.
- Utamakan titik tersimpan. Untuk undangan lama, gunakan tujuan tautan asli bila dapat dipastikan, bukan perkiraan nama/alamat. Jangan memakai tautan pendek langsung sebagai iframe atau menerima HTML iframe bebas.
- Tidak ada pesan kegagalan permanen. Jika peta gagal dimuat, jangan sisakan bingkai rusak. Beri status singkat hanya saat gagal dan pertahankan navigasi langsung. Peta tidak boleh menghambat pembukaan undangan, kalender, RSVP atau ucapan.
- Validasi URL dan sumber embed pada implementasi; izinkan hanya skema serta host penyedia yang disetujui. Jangan memuat skrip/library peta baru atau layanan berbayar/API key tanpa persetujuan terpisah. Jangan menyertakan nama, token atau data tamu pada URL peta.
- Ikuti identitas visual masing-masing template melalui tipografi, bingkai, ikon dan warna kontrol. Pertahankan warna asli peta agar jalan dan penanda terbaca. Bagikan hanya data/perilaku yang sama, bukan susunan visual antar-template.
- Kontrol dapat dipakai dengan keyboard, fokus terlihat dan target sentuh minimal 44 × 44 px. Hubungkan kontrol ke panel unik per acara melalui `aria-controls` dan sinkronkan `aria-expanded`. Peta memiliki judul aksesibel, wadah responsif dan tidak menimbulkan luapan horizontal.
- Masukkan pengujian ke subtask template: beberapa acara/lokasi, tautan kosong atau tidak valid, kegagalan pemuatan, empat varian bila tersedia, 375/768/1024/1440 px, keyboard dan mode demo/preview/guest/public yang relevan. Pastikan tidak ada permintaan jaringan ke sumber embed sebelum klik; gunakan fixture sintetis tanpa membuka tautan tamu nyata.

### Daftar template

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
