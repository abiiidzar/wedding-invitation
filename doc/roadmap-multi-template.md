# Roadmap Multi-Template Wedding Invitation

**Status:** Phase 1 selesai (5/5). Phase 2: 2/6 selesai. Total: 7/74 task. Menunggu persetujuan untuk Task 2.3.

**Tujuan:** Pelanggan dapat mencoba, memilih, dan mengganti tema tanpa mengisi ulang data pernikahan. Pratinjau tidak mengubah undangan yang sudah terbit. Desain Minang Premium tetap dipertahankan.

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
- [ ] **2.3** Sempurnakan pemilihan template berdasarkan slug tema.
- [ ] **2.4** Tetapkan data wajib dan opsional yang diterima setiap template.
- [ ] **2.5** Tangani template yang tidak tersedia agar pelanggan tidak memilih desain yang salah.
- [ ] **2.6** Uji kompatibilitas undangan Minang Premium yang sudah ada.

**Verifikasi 2.1:** Minang Premium sudah sesuai tanpa pemindahan file. Jalankan `php vendor/bin/phpunit tests/Unit/TemplateStructureTest.php` untuk memeriksa keberadaan Minang Premium dan struktur setiap folder tema di `resources/views/templates/`: slug kebab-case, `index.blade.php`, dan minimal satu file Blade di `sections/`. Pemeriksaan aset terpisah di Task 2.2.

**Verifikasi 2.2:** Edit CSS dan JavaScript Minang Premium hanya di `public/themes/minang-premium/`. `index.blade.php` menggunakan `$themeAsset()` dengan `?v=` berdasarkan hash isi masing-masing file. Salinan lama yang berbeda dipindahkan utuh ke `resources/archive/minang-premium/` dan tidak dimuat. Hash keempat file cocok dengan kondisi awal. Render tag Blade dan tes unit lulus; tampilan browser belum diuji.

## Phase 3: Komponen bersama

**Hasil:** Logika umum digunakan bersama tanpa menyeragamkan desain. Sesuaikan daftar ini dengan audit Phase 1 agar kode yang sudah berfungsi baik tidak dipindahkan tanpa alasan.

- [ ] **3.1** Pisahkan logika pemutar musik.
- [ ] **3.2** Pisahkan logika hitung mundur.
- [ ] **3.3** Pisahkan logika RSVP.
- [ ] **3.4** Pisahkan logika ucapan dan doa.
- [ ] **3.5** Pisahkan logika hadiah pernikahan.
- [ ] **3.6** Pisahkan logika salin nomor rekening.
- [ ] **3.7** Standarkan pengaturan section aktif dan nonaktif.
- [ ] **3.8** Uji seluruh fungsi bersama.

## Phase 4: Penyempurnaan Minang Premium

**Hasil:** Minang Premium menjadi acuan teknis untuk template berikutnya tanpa mengubah identitas visualnya.

- [ ] **4.1** Sesuaikan struktur dengan standar yang disepakati.
- [ ] **4.2** Integrasikan komponen bersama.
- [ ] **4.3** Pastikan konten pelanggan berasal dari data undangan.
- [ ] **4.4** Tangani data kosong dan undangan tanpa foto.
- [ ] **4.5** Periksa tampilan di ponsel dan desktop, termasuk nama mempelai yang panjang.
- [ ] **4.6** Optimalkan CSS, JavaScript, dan aset.
- [ ] **4.7** Uji alur undangan dari pembukaan hingga penutup.

## Phase 5: Template Elegant White

**Hasil:** Data undangan yang sama dapat ditampilkan dalam dua desain berbeda. Tinjau satu section per task sebelum melanjutkan.

- [ ] **5.1** Tentukan konsep dan referensi desain.
- [ ] **5.2** Tentukan warna, tipografi, dan aset.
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
- [ ] **5.17** Uji pergantian antara Elegant White dan Minang Premium. Pastikan data dan pengaturan section tetap sama.

## Phase 6: Sistem pratinjau

**Hasil:** Pengunjung bisa melihat demo publik. Pelanggan bisa mencoba tema dengan data sendiri tanpa mengubah tema aktif sampai memilih **Gunakan Tema**.

- [ ] **6.1** Tentukan alur demo publik dan pratinjau pribadi.
- [ ] **6.2** Siapkan data contoh yang sama untuk semua demo.
- [ ] **6.3** Buat route demo, misalnya `/demo/minang-premium` dan `/demo/elegant-white`.
- [ ] **6.4** Buat controller pratinjau.
- [ ] **6.5** Buat pratinjau pribadi yang hanya dapat diakses oleh pengguna yang berhak.
- [ ] **6.6** Buat tombol **Gunakan Tema** untuk mengonfirmasi pilihan.
- [ ] **6.7** Pastikan pratinjau tidak mengubah undangan aktif, statistik tamu, RSVP, atau ucapan asli.

## Phase 7: Katalog dan pemilihan tema

**Hasil:** Pelanggan dapat mencari, mencoba, dan mengganti tema secara mandiri tanpa kehilangan data.

- [ ] **7.1** Rancang tampilan dan alur penggunaan katalog.
- [ ] **7.2** Siapkan gambar pratinjau setiap template.
- [ ] **7.3** Buat halaman katalog untuk tema aktif yang tersedia.
- [ ] **7.4** Tambahkan kategori tema.
- [ ] **7.5** Tambahkan filter dan pencarian.
- [ ] **7.6** Hubungkan tombol **Lihat Demo** dengan demo template.
- [ ] **7.7** Integrasikan pemilihan tema saat membuat undangan.
- [ ] **7.8** Tambahkan fitur ganti tema pada undangan yang sudah ada dan uji keutuhan datanya.
- [ ] **7.9** Validasi hak akses tema gratis dan premium sebelum fitur dirilis.

## Phase 8: Variasi warna

**Hasil:** Dua template menyediakan delapan pilihan visual tanpa menggandakan folder template.

- [ ] **8.1** Audit penggunaan variabel CSS.
- [ ] **8.2** Tentukan cara menyimpan variasi warna per template dan pilihan per undangan.
- [ ] **8.3** Buat variasi Minang Premium: Maroon Gold, Emerald Gold, Navy Gold, Black Gold.
- [ ] **8.4** Buat variasi Elegant White: Ivory Champagne, White Silver, Cream Brown, White Sage.
- [ ] **8.5** Tambahkan pilihan warna pada dashboard.
- [ ] **8.6** Tampilkan perubahan warna dalam pratinjau langsung.
- [ ] **8.7** Uji keterbacaan teks dan pastikan pilihan warna tersimpan dengan benar.

## Phase 9: Penambahan template

**Hasil:** Koleksi tema bertambah secara bertahap. Sebelum mengerjakan setiap template, pecah menjadi subtask seperti Phase 5 dan minta persetujuan per subtask.

- [ ] **9.1** Royal Black (Luxury)
- [ ] **9.2** Botanical Garden (Floral)
- [ ] **9.3** Modern Minimalist (Modern)
- [ ] **9.4** Blush Romance (Romantic)
- [ ] **9.5** Jawa Klasik (Adat)
- [ ] **9.6** Sunda Siger (Adat)
- [ ] **9.7** Islamic Gold (Islami)
- [ ] **9.8** Islamic Tanpa Foto (Islami)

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
