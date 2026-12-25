📁 wedding-platform/
├── 📁 app/
│   ├── 📁 Http/
│   │   ├── 📁 Controllers/
│   │   │   ├── 📁 Admin/             # Controller untuk Dashboard Admin
│   │   │   │   ├── AdminController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── GuestController.php
│   │   │   │   ├── InvitationController.php
│   │   │   │   ├── ThemeController.php
│   │   │   │   └── UserController.php
│   │   │   ├── 📁 Auth/              # Controller bawaan Laravel (Login, Forgot Password)
│   │   │   ├── 📁 Front/             # Controller untuk Tamu Undangan (Frontend)
│   │   │   │   ├── InvitationController.php
│   │   │   │   ├── RSVPController.php
│   │   │   │   ├── VisitorLogController.php
│   │   │   │   └── WishController.php
│   │   │   ├── Controller.php
│   │   │   └── ProfileController.php
│   │   ├── 📁 Middleware/
│   │   │   ├── CheckInvitationOwner.php  # Cek apakah admin owner undangan
│   │   │   ├── CheckUserActive.php       # Cek apakah user non-aktif
│   │   │   ├── GuestTokenMiddleware.php  # Validasi token tamu undangan
│   │   │   ├── PermissionMiddleware.php  # Cek permission (Spatie)
│   │   │   ├── RedirectIfNotAdmin.php
│   │   │   └── RoleMiddleware.php        # Cek role (super_admin, admin, editor)
│   │   └── 📁 Requests/                  # Validasi form request
│   │       ├── 📁 Auth/
│   │       │   └── LoginRequest.php
│   │       ├── StoreRSVPRequest.php
│   │       ├── StoreWishRequest.php
│   │       └── ImportGuestRequest.php
│   ├── 📁 Models/                        # Eloquent Models & Relasi
│   │   ├── Couple.php
│   │   ├── Event.php
│   │   ├── Gallery.php
│   │   ├── Gift.php
│   │   ├── Guest.php
│   │   ├── Invitation.php
│   │   ├── Music.php
│   │   ├── Rsvp.php
│   │   ├── Setting.php
│   │   ├── Story.php
│   │   ├── Theme.php
│   │   ├── User.php
│   │   ├── VisitorLog.php
│   │   └── Wish.php
│   ├── 📁 Policies/                      # Otorisasi (opsional, bisa pakai middleware)
│   │   ├── InvitationPolicy.php
│   │   └── GuestPolicy.php
│   ├── 📁 Providers/
│   │   ├── AppServiceProvider.php
│   │   └── ...
│   └── 📁 Services/                      # Lapisan logika bisnis (Berdasarkan Dokumen Bab 9.3)
│       ├── GuestService.php              # Logic import excel, generate token/QR
│       ├── InvitationService.php
│       ├── RSVPService.php
│       ├── StatisticService.php          # Agregasi data dashboard
│       └── ThemeService.php              # Generate CSS Variables
├── 📁 bootstrap/
│   └── app.php                           # Registrasi alias middleware (role, guest.token, dll)
├── 📁 config/
│   └── ... (auth, database, filesystems, dll)
├── 📁 database/
│   ├── 📁 migrations/                    # Seluruh struktur tabel (users, invitations, guests, dll)
│   ├── 📁 seeders/                       # Data dummy & initial data
│   │   ├── AdminUserSeeder.php
│   │   ├── DatabaseSeeder.php
│   │   ├── EventSeeder.php
│   │   ├── GallerySeeder.php
│   │   ├── GiftSeeder.php
│   │   ├── InvitationSeeder.php
│   │   ├── MusicSeeder.php
│   │   ├── SettingSeeder.php
│   │   ├── StorySeeder.php
│   │   └── ThemeSeeder.php
│   └── 📁 factories/                     # Untuk generate data testing
├── 📁 public/                            # Aset publik (gambar, video, css hasil build)
│   ├── 📁 storage/                       # Simbolik link dari storage/app/public
│   ├── 📁 images/                        # Logo, ikon, background template
│   ├── favicon.ico
│   ├── index.php
│   └── serviceworker.js                  # Untuk PWA & offline mode undangan
├── 📁 resources/
│   ├── 📁 css/
│   │   └── app.css                       # Tailwind CSS directives & custom utility (glassmorphism)
│   ├── 📁 js/
│   │   ├── 📁 stores/                    # State management Alpine.js
│   │   │   ├── guestStore.js             # Simpan data tamu & status RSVP
│   │   │   ├── musicStore.js             # Kontrol play/pause musik
│   │   │   └── wishStore.js              # State daftar ucapan
│   │   ├── app.js                        # Inisialisasi Alpine, AOS, Swiper, LightGallery
│   │   └── bootstrap.js
│   └── 📁 views/
│       ├── 📁 admin/                     # View untuk Dashboard Admin
│       │   ├── 📁 admins/
│       │   ├── 📁 guests/
│       │   ├── 📁 invitations/
│       │   ├── 📁 themes/
│       │   ├── 📁 users/
│       │   └── dashboard.blade.php
│       ├── 📁 auth/                      # View Login, Lupa Password
│       ├── 📁 components/                # Blade Component (x-input, x-table, dll)
│       │   ├── 📁 admin/                 # x-sidebar, x-navbar, x-stat-card
│       │   └── 📁 front/                 # Komponen spesifik frontend undangan
│       │       ├── cover.blade.php
│       │       ├── countdown.blade.php
│       │       ├── couple-profile.blade.php
│       │       ├── event-info.blade.php
│       │       ├── gallery-masonry.blade.php
│       │       ├── hero.blade.php
│       │       ├── love-story.blade.php
│       │       ├── rsvp-form.blade.php
│       │       ├── splash.blade.php
│       │       ├── wedding-gift.blade.php
│       │       └── wish-board.blade.php
│       ├── 📁 front/                     # Folder halaman utama undangan
│       │   └── invitation/
│       │       └── show.blade.php        # Halaman utama yang memanggil semua komponen front
│       ├── 📁 layouts/
│       │   ├── admin.blade.php           # Layout dasar dashboard (sidebar+topbar)
│       │   ├── app.blade.php             # Layout dasar aplikasi biasa
│       │   └── guest.blade.php           # Layout dasar undangan (inject CSS variabel tema)
│       ├── dashboard.blade.php
│       └── welcome.blade.php
├── 📁 routes/
│   ├── api.php                           # (Opsional) Jika ada mobile app nanti
│   ├── auth.php                          # Route login, logout, register
│   ├── channels.php
│   ├── console.php
│   └── web.php                           # Definisi route admin & frontend undangan
├── 📁 storage/
│   └── 📁 app/
│       └── 📁 public/                    # Penyimpanan file upload (foto pengantin, musik, galeri)
│           ├── 📁 galleries/
│           ├── 📁 musics/
│           └── 📁 couples/
├── 📁 tests/
│   ├── 📁 Feature/
│   │   └── AuthenticationTest.php
│   └── 📁 Unit/
├── .env
├── composer.json
├── package.json                          # Dependencies Vite, Tailwind, Alpine, Swiper, AOS
├── tailwind.config.js                    # Konfigurasi warna (gold, maroon, cream) & font
└── vite.config.js
