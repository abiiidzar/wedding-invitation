# Standar animasi dan ornamen template undangan

Standar ini berlaku untuk [fase AN dan setiap template baru](roadmap-multi-template.md). Tujuannya agar gerakan memperkuat karakter desain tanpa menghalangi tamu membaca nama, menemukan acara atau mengirim konfirmasi. Aturan pengerjaan dan persetujuan per subtask tetap mengikuti roadmap.

## 1. Tentukan identitas sebelum membuat aset

Saat menyusun subtask seperti Phase 5, isi tabel berikut untuk template yang akan dibuat. Tinjau konsep sebelum implementasi. **Yang wajib adalah keputusan desain untuk tiap aspek, bukan penggunaan semua efek.** Bila suatu bagian lebih baik diam, catat alasannya.

| Aspek | Keputusan yang harus dicatat |
|---|---|
| Karakter | Suasana, fokus pertama tamu dan pembeda dari template lain selain warna. |
| Ornamen | Bentuk, makna, sumber aset, posisi dan ruang aman untuk teks serta foto. |
| Latar | Elemen yang jatuh atau bergerak, arah, kecepatan, kepadatan ponsel dan desktop, kapan berhenti. |
| Pembukaan | Urutan setelah Buka Undangan, durasi, fokus keyboard dan keadaan akhir tanpa animasi. |
| Gulir | Bagian yang diberi gerak, pemicu, urutan, kondisi data kosong dan perilaku saat kembali ke atas. |
| Varian | Warna ornamen, kontras dan keterbacaan pada setiap palet, dengan dan tanpa foto. |
| Aksesibilitas | Tampilan statis, cara menjeda efek berulang dan perilaku saat preferensi gerak berubah. |

Pecah pekerjaan menjadi konsep, aset, latar, pembukaan, gerak per bagian dan verifikasi. Gunakan susunan visual milik template tersebut. Jangan menjadikan struktur Minang Premium atau Elegant White sebagai syarat untuk tema lain.

## 2. Rujukan untuk dua template awal

Contoh berikut adalah arah desain fase AN, bukan daftar fitur yang sudah tersedia. Pertahankan keputusan visual sebelumnya kecuali perubahan spesifik telah disetujui.

| Momen | Minang Premium | Elegant White |
|---|---|---|
| Sampul | Sudut ukiran, songket dan siluet Rumah Gadang membingkai nama. | Monogram dan ranting tipis membingkai surat. Sisakan ruang putih di sekitar nama. |
| Latar | Serbuk emas jatuh perlahan dengan ukuran dan kecepatan bervariasi. Kilau sesekali hanya pada ornamen. | Debu cahaya tipis dan beberapa kelopak berputar perlahan di tepi. Daun bergerak singkat, bukan terus-menerus di belakang teks. |
| Pembukaan | Tirai adat terbuka ke samping. Hero, nama dan tanggal muncul berurutan. Sasaran 1,5–2 detik untuk keseluruhan gerak, bukan waktu tunggu. | Lipatan amplop terbuka dan lembar surat muncul. Nama, tanggal, lokasi dan pintasan aktif tetap mendahului foto. |
| Kutipan dan profil | Pembatas emas muncul bersama kutipan. Profil masuk dari sisi berlawanan dengan jarak pendek. | Kutipan memudar masuk, profil tampil seperti halaman album. Tanpa foto, gunakan tipografi dan botani. |
| Hitung mundur dan acara | Angka muncul sekali, lalu jadwal tampil berurutan sesuai jumlah acara. | Angka tampil tenang, garis jadwal terbentang dari tengah. |
| Cerita dan galeri | Garis emas mengikuti kemajuan cerita. Foto muncul bertahap dalam bingkai tipis. | Ranting mengikuti bab cerita. Foto tersingkap mengikuti susunan album editorial. |
| Hadiah, RSVP dan ucapan | Gerak singkat pada pembatas atau judul, bukan pada kolom atau tombol. | Kesan kartu sisipan dan buku tamu, tanpa menggeser formulir ketika digunakan. |
| Penutup | Siluet Rumah Gadang dan debu emas kembali sebagai penutup. | Rangkaian daun membingkai monogram sebagai tanda tangan bila inisial tersedia. |

**Arah palet:** Ambil warna dari varian aktif, bukan dari mode terang atau gelap panel admin. Perubahan warna dalam demo atau pratinjau harus langsung diikuti ornamen tanpa memulai ulang pembukaan.

| Template | Penyesuaian per varian |
|---|---|
| Minang Premium | Maroon Gold: emas hangat dan amber. Emerald Gold: champagne dan zamrud. Navy Gold: emas pucat dan putih hangat. Black Gold: emas metalik dengan aksen lebih tegas. |
| Elegant White | Ivory Champagne: ivory dan champagne. White Silver: putih dan perak. Cream Brown: krem dan cokelat muda. White Sage: putih dan hijau sage. |

## 3. Aturan implementasi

### Aset dan pemisahan tema

- Buat ornamen asli atau gunakan aset berizin. Periksa ketepatan nama dan bentuk motif adat sebelum memakainya. Gunakan SVG untuk garis, motif dan ikon, bukan emoji antarmuka.
- Simpan aset di `public/themes/<slug>/` sesuai standar roadmap 1.5. Gunakan `ornaments/`, `images/`, `css/` dan `js/` sesuai kebutuhan. Muat hanya aset tema aktif melalui `$themeAsset()` dengan versi aset. Jangan membuat salinan di folder Blade.
- Pertahankan susunan bagian di `resources/views/templates/<slug>/`. Bagikan hanya perilaku yang benar-benar sama melalui `resources/js/invitation/`. Pertahankan satu inisialisasi Alpine di `resources/js/app.js`.
- Gunakan `data-variant` dan variabel palet tema. Jangan mengikat efek ke `data-ui-theme`, mengubah warna foto pelanggan, atau menambahkan efek undangan ke katalog dan dashboard.

### Pembukaan dan gulir

- Mulai dari tampilan akhir yang terbaca. Jika efek, gambar atau `IntersectionObserver` tidak tersedia, jangan biarkan konten tersembunyi. Jaga komposisi sampul dan sediakan tampilan tanpa foto, tanpa bingkai kosong atau foto pengganti.
- Jalankan pembukaan sekali setelah interaksi pengguna. Jangan menunggu selesainya animasi untuk memulai musik yang diizinkan, mengaktifkan navigasi atau mengakses isi. Kegagalan audio tidak boleh menghambat pembukaan. Kembali ke atas menuju hero, bukan sampul.
- Pengecualian khusus Elegant White yang diminta pengguna pada 30 Desember 2026: tampilkan animasi amplop 1,6 detik dahulu, baru isi dan fokus navigasinya. Musik tetap dimulai dari klik awal. Bila efek dijeda, tab tersembunyi, reduced motion aktif, CSS animasi tidak tersedia atau animasi dibatalkan, langsung tampilkan isi tanpa menunggu.
- Gunakan gulir bawaan browser. Jangan mengunci gulir atau memaksa perpindahan layar. Gunakan kembali observer yang ada bila sesuai. Mainkan efek masuk sekali dan hentikan pengamatan setelah tampil. Pisahkan efek progres seperti garis cerita dari efek masuk satu kali.
- Ikuti `$sections` dan data aktual. Jangan membuat jeda, dekorasi atau target navigasi untuk bagian yang tidak dirender. Jangan memutar ulang animasi saat timer berubah, formulir gagal, ucapan dimuat atau galeri ditutup.

### Kenyamanan dan performa

- Utamakan animasi CSS pada `transform` dan `opacity`. Batasi partikel, kurangi jumlahnya di ponsel, dan hindari pekerjaan berat pada setiap kejadian gulir. Jangan menambah dependensi tanpa persetujuan.
- Hentikan efek berulang ketika bagian di luar layar atau tab tersembunyi. Bersihkan observer, timer dan listener ketika tidak diperlukan. Jangan melanjutkan efek yang sudah dijeda pengguna.
- Hormati `prefers-reduced-motion: reduce` sejak awal dan saat berubah. Tampilkan keadaan akhir langsung tanpa partikel bergerak, parallax, gulir halus paksa atau penundaan konten. Sediakan kontrol jeda dan lanjutkan untuk dekorasi yang bergerak terus, terpisah dari musik dan hitung mundur.
- Tandai dekorasi dengan `aria-hidden="true"` atau `alt=""` sesuai elemen. Hindari fokus pada dekorasi dan gunakan `pointer-events: none` pada lapisan hias. Jangan menutupi wajah, teks, QR, fokus keyboard atau kontrol. Hindari kilatan cepat.
- Pertahankan kontras teks biasa dan placeholder minimal 4,5:1, teks besar 3:1, serta target sentuh minimal 44 × 44 piksel. Periksa juga saat ornamen bergerak melintasi latar.

## 4. Kriteria penerimaan

Gunakan data sintetis, bukan tautan tamu nyata. Catat hasil dan keterbatasan setiap pemeriksaan dalam laporan task. Jangan menandai selesai hanya berdasarkan tangkapan layar statis.

| Pemeriksaan | Bukti yang diperlukan |
|---|---|
| Visual | Bandingkan sampul, transisi, isi dan penutup sebelum dan sesudah pada 375, 768, 1024 dan 1440 px. Periksa setiap varian, nama panjang, beberapa acara, foto gagal atau kosong, dan bagian nonaktif. Tidak ada luapan horizontal atau perubahan potongan foto yang tidak disetujui. |
| Gerak | Amati pembukaan, gulir cepat, gulir balik, pintasan langsung, jeda, pergantian tab dan pengurangan gerak. Catat urutan atau rekaman singkat. Tidak ada animasi ganda atau bagian yang tertinggal transparan. |
| Interaksi | Uji keyboard, fokus dan sentuhan. Periksa musik opsional, hitung mundur, kalender, navigasi, galeri, salin rekening, RSVP dan ucapan sesuai fitur aktif. |
| Mode | Periksa `demo`, `preview`, `guest` dan `public` sesuai jalur render aktual. Jangan memaksa jalur publik lama memakai template baru. Demo dan pratinjau tidak mencatat kunjungan atau respons tamu. |
| Performa | Bandingkan ukuran aset dan kelancaran pembukaan serta gulir dengan kondisi awal pada perangkat atau emulasi yang sama. Pastikan efek di luar layar berhenti dan jumlah elemen tidak terus bertambah. Bedakan hasil emulasi dari perangkat fisik. |
| Regresi | Jalankan pemeriksaan Blade, tes PHP dan JavaScript terkait, build Vite aman `npm run build -- --no-emptyOutDir`, detektor Impeccable pada UI yang berubah dan `git diff --check`. Catat hasil aktual serta pemeriksaan yang belum dilakukan. |
