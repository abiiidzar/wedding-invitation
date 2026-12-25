📘 Dokumen Perancangan Lengkap – Platform Undangan Pernikahan Digital Premium (Minangkabau Modern)

---

📑 Daftar Isi

1. Ringkasan Eksekutif & Tujuan Bisnis
2. Arsitektur Sistem
3. Domain Model & Entitas
4. Desain Database
5. Use Case & User Stories
6. Desain UI/UX & Wireframe Naratif
7. Alur Proses Utama (Flowchart)
8. Frontend Architecture
9. Backend Architecture
10. Routing & API Endpoints
11. Keamanan & Validasi
12. Testing Strategy
13. Deployment & DevOps
14. Rencana Skalabilitas (Multi‑Template & Multi‑User)
15. Integrasi Pihak Ketiga
16. Panduan Pengembangan
17. Penutup

---

1. Ringkasan Eksekutif & Tujuan Bisnis

Visi Produk:
Membangun platform undangan pernikahan digital premium yang menggabungkan kemewahan adat Minangkabau dengan teknologi modern, dikemas sebagai SaaS yang dapat digunakan oleh pasangan pengantin maupun vendor pernikahan.

Target Pengguna:

· Pasangan pengantin (end‑user melalui antarmuka wizard).
· Vendor / wedding organizer (reseller).
· Admin super (mengelola template, pengguna, sistem).

Diferensiasi Utama:

· Tema adat Minangkabau (Rumah Gadang, songket, ukiran) – dapat diperluas ke 20+ tema lain.
· Pengalaman tamu yang imersif (cover sekali buka, nama otomatis, RSVP pintar, check‑in QR).
· Dashboard admin lengkap dengan statistik real‑time, import/export, dan theme builder tanpa kode.
· Siap komersial: multi‑user, multi‑template, payment gateway (rencana selanjutnya).

---

2. Arsitektur Sistem

Pola:
Monolithic Laravel Application dengan pemisahan ketat antara Admin Panel dan Frontend Undangan.
Opsional di masa depan: API terpisah jika mobile app diperlukan.

Diagram High‑Level (Tekstual):

```
[Browser Client]
   │
   ├─ /admin/* → Middleware Auth + Role → Admin Controllers → Services → Repositories → DB
   │
   └─ /invitation/{slug}/{token} → Guest Middleware (check token) → Front Controllers → View
        └─ AJAX calls → API routes → RSVP/Wish Controllers → DB
```

Komponen Utama:

· Web Server: Nginx / Apache
· Application: Laravel 13 (PHP 8.4)
· Database: MySQL 8 (InnoDB)
· Cache: Redis (untuk session, rate limiting, countdown)
· Storage: Local / S3 (untuk gambar, video, musik)
· Queue: Database / Redis (untuk import Excel, broadcast WhatsApp)
· Asset Building: Vite + Tailwind CSS + Alpine.js

---

3. Domain Model & Entitas

Entitas Inti

· User – Admin sistem, owner, editor.
· Invitation – Satu undangan milik satu user.
· Couple – Data pengantin (1‑1 dengan Invitation).
· Event – Akad, Resepsi, Ngunduh Mantu (many‑to‑1).
· Story – Timeline cinta (many‑to‑1).
· Gallery – Foto/video (many‑to‑1).
· Gift – Rekening bank / QRIS (many‑to‑1).
· Guest – Tamu undangan (many‑to‑1 Invitation).
· RSVP – Konfirmasi kehadiran (one‑to‑one dengan Guest).
· Wish – Ucapan (many‑to‑1 Invitation, many‑to‑1 Guest).
· Theme – Pengaturan tema (many‑to‑1 Invitation).
· Music – Daftar musik yang tersedia, dan playlist untuk Invitation (many‑to‑many via pivot).
· Setting – Pengaturan global per invitation (SEO, dll) – disimpan sebagai key‑value.
· VisitorLog – Log kunjungan tamu (many‑to‑1 Invitation, many‑to‑1 Guest).

Relasi Kunci

· Invitation hasOne Couple, hasMany Event, Story, Gallery, Gift, Guest, Wish, VisitorLog, hasOne Theme, belongsToMany Music.
· Guest hasOne RSVP, hasMany Wish.

---

4. Desain Database

4.1 Tabel users

Kolom Tipe Keterangan
id bigint (PK) 
name varchar(255) 
email varchar(255) unique
password varchar(255) bcrypt
role enum('super_admin','admin','editor') default 'admin'
timestamps  

4.2 Tabel invitations

Kolom Tipe Keterangan
id bigint (PK) 
user_id bigint (FK) nullable (jika multi‑user nanti)
couple_id bigint (FK) nullable
theme_id bigint (FK) 
slug varchar(100) unique, untuk URL
is_active tinyint(1) default 1
timestamps  

Indeks: slug, user_id.

4.3 Tabel couples

Kolom Tipe
id bigint (PK)
invitation_id bigint (FK) unique
groom_name varchar(255)
bride_name varchar(255)
groom_parents text
bride_parents text
groom_photo varchar(255)
bride_photo varchar(255)
cover_image varchar(255)
cover_video varchar(255)
description text
social_media json
timestamps 

4.4 Tabel events

Kolom Tipe
id bigint (PK)
invitation_id bigint (FK)
type enum('akad','resepsi','ngunduh_mantu')
name varchar(255)
date date
time time
timezone varchar(50) default 'Asia/Jakarta'
location text
maps_url text
maps_embed text
qr_code varchar(255)
order smallint
timestamps 

Indeks: (invitation_id, type).

4.5 Tabel stories

Kolom Tipe
id bigint (PK)
invitation_id bigint (FK)
title varchar(255)
date date
description text
photo varchar(255)
order smallint
timestamps 

4.6 Tabel galleries

Kolom Tipe
id bigint (PK)
invitation_id bigint (FK)
type enum('photo','video')
file_path varchar(255)
thumbnail varchar(255)
caption varchar(255) nullable
order smallint
timestamps 

4.7 Tabel gifts

Kolom Tipe
id bigint (PK)
invitation_id bigint (FK)
bank_name varchar(100)
account_number varchar(50)
account_holder varchar(255)
qris_image varchar(255)
address text
order smallint
timestamps 

4.8 Tabel guests

Kolom Tipe
id bigint (PK)
invitation_id bigint (FK)
name varchar(255)
phone varchar(20)
address text nullable
category enum('keluarga','teman','rekan_kerja','vip','lainnya')
notes text nullable
token char(64) unique
qr_code varchar(255)
status enum('unopened','opened','rsvped','transferred','checked_in') default 'unopened'
timestamps 

Indeks: (invitation_id, token), token.

4.9 Tabel rsvps

Kolom Tipe
id bigint (PK)
guest_id bigint (FK) unique
invitation_id bigint (FK)
attendance enum('hadir','tidak_hadir')
guest_count smallint
message text nullable
timestamps 

4.10 Tabel wishes

Kolom Tipe
id bigint (PK)
guest_id bigint (FK)
invitation_id bigint (FK)
message text
likes integer default 0
is_hidden tinyint(1) default 0
timestamps 

4.11 Tabel themes

Kolom Tipe
id bigint (PK)
name varchar(100)
primary_color char(7)
secondary_color char(7)
accent_color char(7)
font_family varchar(100)
background_type enum('image','video','gradient')
background_value text
cover_style varchar(50)
animation_set varchar(50)
is_active tinyint(1)
timestamps 

4.12 Tabel musics

Kolom Tipe
id bigint (PK)
title varchar(255)
file_path varchar(255)
duration integer
timestamps 

4.13 Tabel invitation_music (pivot)

Kolom Tipe
invitation_id bigint (FK)
music_id bigint (FK)
order smallint

4.14 Tabel settings

Kolom Tipe
id bigint (PK)
invitation_id bigint (FK)
key varchar(100)
value text

Indeks unik: (invitation_id, key).

4.15 Tabel visitor_logs

Kolom Tipe
id bigint (PK)
invitation_id bigint (FK)
guest_id bigint (FK) nullable
ip_address varchar(45)
user_agent text
device_type varchar(20)
visited_at timestamp
duration integer

---

5. Use Case & User Stories

Admin (Owner / Admin / Editor)

· Kelola Undangan: Membuat undangan baru (via wizard), mengisi data pengantin, acara, cerita cinta, galeri, gift.
· Kelola Tamu: Menambah tamu manual / import Excel. Setiap tamu otomatis mendapat token & link undangan.
· Lihat Statistik: Melihat jumlah view, RSVP, wish, grafik kunjungan, status tamu.
· Moderasi Ucapan: Menyembunyikan atau menghapus ucapan.
· Ubah Tema: Memilih dari daftar tema atau mengkustomisasi warna/font via theme builder.
· Musik: Upload lagu, atur playlist.
· SEO: Mengatur meta tags, favicon.
· Manajemen User (Super Admin): Menambah admin/editor, mengatur permission.

Tamu Undangan

· Menerima Link Undangan: Link unik berisi slug undangan + token tamu.
· Membuka Undangan: Jika token valid, tampil cover dengan nama tamu, lalu masuk ke konten. Status tamu menjadi "opened".
· Lihat Detail Acara: Countdown, lokasi, Google Maps, QR code.
· Konfirmasi Kehadiran (RSVP): Mengisi form, nama otomatis dari token (readonly). Setelah kirim, tombol berubah menjadi konfirmasi, mencegah pengiriman ulang.
· Mengirim Ucapan & Doa: Bisa mengirim banyak ucapan, menambahkan emoji.
· Melihat Gift: Copy rekening, lihat QRIS, alamat pengiriman.
· Like Ucapan: Memberi like pada ucapan orang lain.
· Check‑in Digital (opsional): Panitia scan QR code tamu untuk mencatat kehadiran fisik.

---

6. Desain UI/UX & Wireframe Naratif

6.1 Loading Screen (Splash)

· Logo pasangan (berbentuk cincin atau monogram).
· Progress bar animasi dengan aksen emas.
· Teks “The Wedding of” muncul setelah 2 detik.

6.2 Opening Cover

· Mode Desktop: Background video/gambar fullscreen, overlay hitam transparan.
· Konten Tengah: Nama pengantin dengan font elegan (Playfair Display), ornamen Rumah Gadang.
· Salam Tamu: “Kepada Yth. [Nama Tamu]” diambil dari token.
· Tombol Buka Undangan: Animasi ping/pulse, ketika diklik, cover menghilang (fade out) dan auto‑scroll ke Hero.
· Music Control: Tombol play/pause kecil di pojok kanan bawah.

6.3 Hero Section

· Slider 3–4 foto pengantin dengan transisi swipe (Swiper.js).
· Overlay gradient emas‑hitam.
· Countdown realtime dengan kotak kaca (glassmorphism).
· Ayat Al‑Qur’an / Quote romantis.

6.4 Profil Mempelai

· Dua foto bulat berbingkai emas, dipisahkan ikon hati.
· Nama, orang tua, tombol Instagram (ikon).
· Background ukiran Minang transparan.

6.5 Love Story Timeline

· Timeline vertikal dengan garis emas.
· Setiap item: tahun, foto kecil, lokasi (ikon pin), caption.
· Animasi muncul saat scroll (AOS).

6.6 Informasi Acara

· Kartu kaca (glass) per acara (Akad, Resepsi).
· Detail: hari/tanggal, jam, lokasi, tombol “Google Maps”, “Save to Calendar” (dropdown .ics).
· Embedded Google Maps.
· QR Code lokasi.

6.7 Countdown Real‑Time

· 4 blok: Hari, Jam, Menit, Detik. Angka besar, animasi flip.

6.8 Galeri Masonry

· Grid foto dengan tinggi bervariasi (masonry layout via CSS columns).
· Klik membuka LightGallery: zoom, swipe, tombol download.

6.9 Video Prewedding

· Thumbnail dengan tombol play overlay. Klik memutar video di modal (YouTube/Vimeo atau self‑hosted).

6.10 Wedding Gift

· Daftar rekening: logo bank, nomor rekening, tombol “Copy”.
· QRIS image, klik fullscreen.
· Alamat pengiriman (jika ada).

6.11 RSVP

· Form: Nama (readonly), radio “Hadir / Tidak Hadir”, input jumlah tamu (muncul hanya jika Hadir), textarea pesan.
· Jika tamu sudah pernah kirim, form diganti dengan ucapan terima kasih dan status hadirnya.

6.12 Ucapan & Doa

· Daftar kartu ucapan (avatar inisial, nama, pesan, waktu, tombol like).
· Filter: terbaru, terlama.
· Form kirim ucapan dengan emoji picker (Alpine.js).

6.13 Footer

· Ucapan terima kasih, nama pengantin, ikon back to top.

6.14 Floating Elements (Mobile)

· Bottom Navigation: Ikon‑ikon persegi panjang melengkung, glassmorphism.
· WhatsApp Float: Tombol hijau di kanan bawah.
· Music Player Float: Tombol speaker dengan animasi gelombang suara, di kiri bawah.

6.15 Admin Panel UI

· Sidebar kiri dengan logo, menu navigasi berhirarki.
· Topbar: judul halaman, notifikasi, dropdown user.
· Dashboard: card statistik (total view, RSVP, hadir, tidak hadir, wish, transfer), grafik batang/garis.
· Tabel data: menggunakan Blade component <x-table> dengan fitur sort, search, pagination.
· Form: layout dua kolom untuk desktop, satu kolom mobile. Menggunakan <x-input>, <x-file-upload>, dll.

---

7. Alur Proses Utama (Flowchart)

7.1 Alur Tamu Membuka Undangan

```
Tamu buka link → Cek token di DB
   ├─ Tidak valid → Tampil halaman 404 (dengan tema)
   └─ Valid → Catat visitor_log (IP, device, waktu)
         → Tampilkan cover dengan nama tamu
         → Tamu klik “Buka Undangan”
            → Cover hilang, simpan status di localStorage
            → Musik mulai (autoplay, muted by browser policy → perlu interaksi)
            → Scroll ke hero
            → Tamu eksplor konten (scroll)
```

7.2 Alur RSVP

```
Tamu isi RSVP → Validasi (FormRequest)
   → Cek apakah guest sudah memiliki RSVP
      ├─ Sudah → Response JSON error “Anda sudah mengirim RSVP”
      └─ Belum → Simpan RSVP, update status guest jadi ‘rsvped’
            → Kembalikan pesan sukses + update UI (tombol berubah)
            → Refresh daftar ucapan via AJAX (opsional)
```

7.3 Alur Admin Menambah Tamu (Import Excel)

```
Admin upload file Excel → Proses di queue
   → Baca baris, validasi (nama, phone wajib)
   → Generate token random 64 karakter, QR code (menggunakan library)
   → Insert ke database (chunk)
   → Kirim notifikasi email (opsional) atau siapkan broadcast WhatsApp
   → Kembalikan response sukses dengan jumlah tamu yang berhasil diimport
```

7.4 Alur Check‑in Tamu (QR Scan)

```
Panitia scan QR (via kamera atau aplikasi pihak ketiga)
   → Baca token dari QR → Cari guest by token
   → Jika ditemukan dan status bukan 'checked_in'
        → Update status menjadi 'checked_in' dan catat waktu
        → Tampilkan pesan selamat datang di layar panitia
   → Jika sudah checked_in → Tampilkan peringatan “Tamu sudah check‑in”
```

---

8. Frontend Architecture

8.1 Tailwind CSS Configuration

· Custom colors: gold: '#D4AF37', maroon: '#800000', cream: '#F5E6CC'.
· Extended fontFamily: ‘display’ → ‘Playfair Display’, ‘body’ → ‘Nunito’.
· Custom animations: float, fade-in, shimmer, etc. (di tailwind.config.js).

8.2 Alpine.js Stores dan Komponen

· guestStore: menyimpan data tamu (nama, token), status RSVP, wish list.
· musicStore: kontrol play/pause, playlist, volume.
· rsvpForm: binding data, loading state, error handling.
· wishList: filter, like via fetch.
· coverInteraction: deteksi klik “Buka Undangan”, set localStorage.

8.3 Blade Component Hierarchy

```
<x-guest-layout>   (untuk frontend undangan)
   <x-splash />
   <x-cover />
   <x-hero />
   <x-couple-profile />
   <x-love-story />
   <x-event-info />
   <x-countdown />
   <x-gallery-masonry />
   <x-video-player />
   <x-wedding-gift />
   <x-rsvp-form />
   <x-wish-board />
   <x-footer />
   <x-floating-nav />
   <x-floating-whatsapp />
   <x-music-player />
</x-guest-layout>

<x-admin-layout>   (untuk dashboard)
   <x-sidebar />
   <x-navbar />
   <x-content>
      <!-- Berbagai form, tabel, kartu statistik -->
   </x-content>
</x-admin-layout>
```

8.4 Asset Pipeline (Vite)

· resources/js/app.js: inisialisasi Alpine, AOS, GSAP, Swiper, LightGallery.
· resources/css/app.css: Tailwind directives, custom components, glassmorphism utilities.
· vite.config.js: alias, plugin (Vue opsional jika nanti).

8.5 PWA & Offline

· Service worker di public/serviceworker.js: caching shell halaman undangan, gambar, font, CSS.
· Manifest.json: nama, ikon, warna tema.

---

9. Backend Architecture

9.1 Middleware

· Authenticate: default Laravel.
· RoleMiddleware: cek role user (super_admin, admin, editor).
· GuestTokenMiddleware: untuk route invitation, tangkap token dari URL, validasi, dan share data tamu ke view.

9.2 Controllers

· Admin:
  · DashboardController (statistics)
  · CoupleController (edit)
  · EventController
  · StoryController
  · GalleryController
  · GiftController
  · GuestController (import/export, CRUD)
  · RSVPController (list)
  · WishController (moderasi)
  · ThemeController
  · MusicController
  · SeoController / SettingController
  · UserController (super admin)
· Front:
  · InvitationController@show (menampilkan halaman undangan)
  · RSVPController@store (AJAX)
  · WishController@index, store, like (AJAX)
  · VisitorLogController (tracking)

9.3 Services Layer

· InvitationService: logika bisnis terkait pembuatan undangan, duplikasi.
· GuestService: generate token, QR code, import Excel, broadcast link.
· RSVPService: cek status, simpan, update statistik.
· StatisticService: agregasi data view, RSVP, wish per undangan.
· ThemeService: apply theme customization, generate CSS variables.
· MusicService: manajemen playlist per undangan.
· VisitorService: tracking dan log.

9.4 Repositories (opsional untuk abstraksi query)

· GuestRepository
· InvitationRepository

9.5 Policies

· InvitationPolicy: memastikan user hanya bisa mengelola undangannya sendiri (kecuali super admin).
· GuestPolicy: akses ke data tamu.

9.6 Form Requests

· StoreRSVPRequest: validasi unique per guest, required fields.
· StoreWishRequest
· ImportGuestRequest: validasi file Excel (mimes, size).
· UpdateCoupleRequest, StoreEventRequest, dsb.

9.7 Events & Listeners (Opsional)

· GuestOpenedInvitation → Listener LogVisitorActivity
· RSVPSubmitted → Listener UpdateGuestStatus
· WishReceived → Listener NotifyAdmin (email/in‑app)

---

10. Routing & API Endpoints

10.1 Web Routes (Admin – perlu auth)

```
/admin/dashboard
/admin/couple
/admin/events
/admin/stories
/admin/galleries
/admin/gifts
/admin/guests          (CRUD, import, export)
/admin/guests/{guest}
/admin/rsvps
/admin/wishes
/admin/themes
/admin/musics
/admin/settings/seo
/admin/settings/general
/admin/users           (super admin)
```

10.2 Web Routes (Frontend Undangan)

```
GET  /invitation/{slug}/{token}   → InvitationController@show
POST /invitation/{slug}/{token}/rsvp   → RSVPController@store
GET  /invitation/{slug}/{token}/wishes → WishController@index
POST /invitation/{slug}/{token}/wishes → WishController@store
POST /wishes/{wish}/like              → WishController@like
POST /visitor/log                     → VisitorLogController@log
```

10.3 API Routes (jika dipisah untuk mobile app)

Mirip dengan frontend routes, prefix /api/v1.

---

11. Keamanan & Validasi

· Token Generation: Str::random(64) untuk setiap guest, unik, indexed.
· Rate Limiting: RSVP dan Wish: max 5 request per menit per IP.
· XSS: Blade escaping default, sanitasi input teks dengan strip_tags (atau cukup validasi).
· CSRF: Untuk setiap POST request (AJAX wajib kirim header X-CSRF-TOKEN).
· File Upload: Validasi ekstensi, MIME type, ukuran maksimal (10 MB gambar, 50 MB video). Simpan di storage yang tidak bisa diakses langsung tanpa otorisasi (private disk untuk beberapa file).
· Authorization: Policy untuk memastikan admin hanya bisa mengakses data undangannya.
· SQL Injection: Eloquent ORM, tidak ada raw query kecuali untuk agregasi yang sudah di‑bind.
· Password: Bcrypt untuk user admin.

---

12. Testing Strategy

· Unit Tests: Untuk Service classes (RSVPService, GuestService).
· Feature Tests:
  · Admin dapat membuat undangan, menambah tamu, mengubah tema.
  · Tamu mengakses link undangan dengan token valid/invalid.
  · Tamu submit RSVP (valid, duplikasi).
  · Tamu mengirim wish, like wish.
  · Admin moderasi wish.
· Browser Tests (Dusk): Alur buka cover, klik buka undangan, scroll ke RSVP, submit.
· Integration Tests: Import Excel, validasi struktur file.

---

13. Deployment & DevOps

· Environment: .env dengan konfigurasi database, mail, storage.
· Build Steps: composer install --no-dev, npm ci && npm run build.
· Web Server: Nginx dengan konfigurasi rewrite untuk Laravel.
· SSL: Let’s Encrypt.
· Queue: Supervisor untuk worker (import Excel, broadcast WhatsApp).
· Backup: Harian database dan storage.
· Monitoring: Laravel Telescope (development), Sentry (production).

---

14. Rencana Skalabilitas (Multi‑Template & Multi‑User)

Sistem sudah dirancang untuk mendukung banyak pengguna (vendor) dan banyak template.

· Multi‑Tenancy Sederhana: Setiap Invitation terikat pada user_id. Admin hanya melihat data miliknya.
· Template Engine:
  · Tabel themes menyimpan preset.
  · View frontend akan menggunakan CSS variables yang di‑generate dari ThemeService berdasarkan theme_id invitation.
  · Components (cover, hero, dll) dibuat generic, parameterized dengan data dari database.
· Marketplace (Fase 2):
  · Admin super bisa membuat template baru dari panel.
  · User biasa bisa memilih template saat membuat undangan (wizard).
  · Payment gateway untuk subscription / pembelian template.
· Performance: Optimasi query dengan eager loading, caching data undangan (Redis) karena jarang berubah.

---

15. Integrasi Pihak Ketiga

· Google Maps: Embed API untuk peta, Geocoding opsional.
· Google Calendar / Apple Calendar: Generate link add to calendar atau file .ics dinamis.
· WhatsApp: Broadcast tamu via wa.me link (manual klik) atau WhatsApp Business API (untuk otomatisasi).
· QR Code: Library simplesoftwareio/simple-qrcode untuk generate QR code tamu dan lokasi.
· Cuaca: OpenWeatherMap API (opsional, jika ingin menampilkan cuaca).
· Analytics: Google Analytics / Facebook
16. Panduan Pengembangan

· Coding Standard: PSR‑12, Laravel conventions.
· Git Flow: Branch main (production), develop, feature/*.
· Naming: Controller plural (e.g., GuestsController), method CRUD (index, create, store, edit, update, destroy).
· Blade Components: Gunakan nama x‑ sesuai fungsi (e.g., x‑btn, x‑input‑group).
· Alpine.js: State management kecil, jangan bercampur dengan jQuery.
· Komitmen terhadap Kualitas: Setiap fitur harus disertai test minimal unit/feature, dan melalui code review.

---

17. Penutup

Dokumen ini merupakan cetak biru komprehensif untuk memulai pengembangan platform undangan pernikahan digital Minangkabau Modern. Semua aspek dari arsitektur, basis data, antarmuka, keamanan, hingga rencana komersial telah dirinci. Tim pengembang dapat langsung menggunakan dokumen ini sebagai acuan untuk memulai implementasi tanpa kebingungan.

apakah anda sudah paham ttg project saya ini, cukup katakan ok
