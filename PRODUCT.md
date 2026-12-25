# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- Tamu membuka tautan undangan di ponsel atau desktop untuk mengenali pasangan, memeriksa jadwal dan lokasi, lalu mengonfirmasi kehadiran bila RSVP tersedia. Tamu tidak memerlukan akun dashboard.
- Pelanggan memilih desain dan cara pengerjaan, menyiapkan bahan undangan, lalu membagikan tautan dan memantau respons tamu.
- Admin menangani pesanan dan akses pelanggan sesuai kewenangannya. Pada layanan Terima Beres, admin juga mengerjakan isi undangan.

## Product Purpose

Satu undangan menyimpan data pernikahan dan tamu untuk berbagai template. Tamu harus mudah menemukan informasi acara. Saat admin mengganti desain, pelanggan tidak perlu mengisi ulang data atau kehilangan tautan, pengaturan, RSVP maupun ucapan.

## Positioning

Template menentukan tampilan, paket menentukan fitur dan batas penggunaan, sedangkan layanan menentukan siapa yang mengerjakan isi undangan. Dalam model yang dituju, satu akun dapat memiliki beberapa undangan dengan layanan berbeda.

## Operating Context

Alur layanan yang dituju, belum tersedia secara menyeluruh:

1. Pengunjung memilih template dan layanan sebelum memesan lewat WhatsApp. Pesan tidak otomatis memberikan akses.
2. Admin mengonfirmasi pesanan dan pembayaran secara manual, membuat atau memilih akun, menetapkan undangan, template dan layanan, lalu memberikan akses. Setelah pemesanan, hanya admin berwenang yang boleh mengganti template atas permintaan pelanggan.
3. **Buat Sendiri** (`self_service`): pelanggan mengedit isi sesuai paket, memeriksa pratinjau dan memublikasikan sendiri.
4. **Terima Beres** (`full_service`): admin mengolah bahan pelanggan. Pelanggan meninjau pratinjau, meminta revisi atau menyetujui hasil. Admin memublikasikan setelah persetujuan.

Kedua layanan memakai satu login dan dashboard yang menyesuaikan diri dengan undangan terpilih. Pelanggan dapat mengelola tamu, berbagi tautan serta melihat RSVP, ucapan dan statistik undangan sendiri. Server harus memeriksa kepemilikan dan izin per undangan, bukan mengandalkan menu yang terlihat.

## Capabilities and Constraints

Saat ini Laravel menyiapkan data bersama dari relasi undangan untuk Blade. Tamu valid memakai template sesuai slug atau alias lama yang eksplisit. Jalur publik tanpa tamu memakai tampilan terpisah, bukan demo atau pratinjau pribadi. Pengaturan bagian halaman mengatur presentasi, bukan izin endpoint. Interaksi bersama mencakup musik, hitung mundur, RSVP, ucapan dan salin rekening.

Role saat ini `super_admin`, `admin` dan `editor`. Registrasi publik masih tersedia. Role `customer`, `invitations.service_type`, kemungkinan `managed_by`, dashboard pelanggan dinamis dan pembatasan layanan di atas masih rencana. Harga, batas paket dan jatah revisi belum ditetapkan. Jangan menganggap pratinjau admin saat ini bebas dari pencatatan kunjungan tamu.

## Brand Commitments

Setiap template mempunyai identitas sendiri. Pertahankan karakter Minang Premium dan kompatibilitas undangan lama. Gunakan SVG atau aset ikon sesuai tema untuk tombol, navigasi, indikator dan dekorasi undangan, bukan emoji bawaan. Pertahankan emoji dalam tulisan pelanggan dan tamu.

## Evidence on Hand

- `app/View/InvitationTemplateData.php` dan `app/View/InvitationTemplateResolver.php` menetapkan kontrak data dan pemilihan tampilan. `resources/js/app.js` mendaftarkan modul di `resources/js/invitation/`.
- `resources/views/templates/minang-premium/index.blade.php` menjadi acuan teknis jalur tamu. `resources/views/front/invitation/show.blade.php` menangani jalur publik.
- `routes/auth.php` dan `app/Http/Controllers/Admin/UserController.php` menunjukkan registrasi dan role saat ini. `doc/roadmap-multi-template.md` memisahkan rencana layanan dari pekerjaan terverifikasi.
- `tests/Feature/InvitationTemplateAvailabilityTest.php` memakai data sintetis untuk regresi. Hasilnya bukan bukti penggunaan pelanggan atau kesiapan produksi.

## Product Principles

1. Dahulukan kebutuhan tamu untuk mengenali pasangan, mengetahui waktu dan tempat, serta memberi jawaban.
2. Bagikan data dan perilaku, bukan susunan halaman. Perubahan desain tidak boleh mengubah isi atau riwayat undangan.
3. Tampilkan informasi yang tersedia. Jangan mengarang tanggal, foto pasangan, rekening atau QR. Bila gambar gagal, pertahankan teks dan tindakan yang masih berguna.
4. Bedakan hak pelanggan, admin dan tamu. Pratinjau dan demo yang direncanakan tidak boleh mengubah data atau statistik undangan asli.

## Accessibility & Inclusion

Nama panjang harus terbaca utuh tanpa gulir horizontal. Pastikan jadwal, lokasi dan formulir tetap dapat dipahami tanpa foto, musik atau animasi. Beri label pada kontrol, tampilkan fokus keyboard, sediakan area sentuh yang memadai dan jelaskan keberhasilan atau kegagalan dengan teks, bukan warna saja. Hormati preferensi pengurangan gerak.
