# tiket-prd-only — Aplikasi Pemesanan Tiket Pesawat (PHP + MySQL)

- **URL Website (Deploy Publik)**: https://tiket-prd-only-production.up.railway.app (akses publik tanpa login, diuji HTTP 200 OK & alur penuh pada 17 Desember 2026)
- **Status**: Prototipe fungsional berbasis PRD untuk tugas kuliah Rekayasa Interaksi (seluruh data maskapai, tarif, dan pembayaran bersifat **ilustrasi**, bukan layanan resmi).

---

## 1. Ringkasan dan Latar Belakang Masalah

Produk ini adalah aplikasi web pemesanan tiket pesawat (terinspirasi alur pemesanan Traveloka) yang dirancang untuk mengevaluasi dan memperbaiki pengalaman pemilihan **Layanan Tambahan** berbayar (asuransi keterlambatan dan pesan mobil bandara) agar tidak terlewat atau terbeli tanpa disadari pengguna.

Berdasarkan riset awal pada alur pemesanan tiket pesawat, ditemukan lima permasalahan utama pengguna:
1. **M1**: Layanan tambahan terpilih otomatis sehingga pengguna tidak menyadari adanya item berbayar tambahan.
2. **M2**: Total harga berubah di tengah alur (misalnya dari `Rp2.035.215` menjadi `Rp2.285.215` hingga total bayar akhir) tanpa penjelasan yang jelas.
3. **M3**: Label tindakan seperti tombol `"Hapus"` dan kalimat `"Perjalanan Anda terlindungi"` terasa ambigu bagi pengguna.
4. **M4**: Halaman di tengah alur terlalu padat sehingga cenderung dilewati ketika pengguna terburu-buru.
5. **M5**: Istilah layanan sulit dipahami dan akses bantuan sulit ditemukan saat pengguna ragu.

## 2. Tujuan dan Metrik Keberhasilan

### Tujuan Produk
- Mencegah pembelian layanan tambahan yang tidak disengaja dengan mewajibkan keputusan sadar dari pengguna pada setiap layanan berbayar.
- Memberikan transparansi biaya sejak awal pencarian hingga pembayaran akhir beserta rincian perubahannya.
- Menyediakan alur pemesanan yang ringkas, mudah dipahami, dan memiliki akses bantuan yang jelas.

### Metrik Keberhasilan (Target Evaluasi)
| Metrik | Target | Status Pengukuran |
| --- | --- | --- |
| Task Success Rate (alur utama hingga konfirmasi) | >= 90% | `TODO: Diukur setelah uji ketergunaan nyata` |
| Kesadaran Pilihan Layanan Tambahan (tidak salah pilih/terlewat) | >= 95% | `TODO: Diukur setelah uji ketergunaan nyata` |
| Waktu Penyelesaian Tugas (Time on Task) | <= 3 menit | `TODO: Diukur setelah uji ketergunaan nyata` |
| Skor Kepuasan / Pemahaman Biaya | >= 4.0 / 5.0 | `TODO: Diukur setelah uji ketergunaan nyata` |

## 3. Pengguna Target dan Persona

- **Pengguna Target**: Pelajar, mahasiswa, dan pelancong mandiri di Indonesia yang memesan tiket pesawat secara daring melalui ponsel maupun desktop, sensitif terhadap perubahan harga total, dan membutuhkan kejelasan biaya sebelum membayar.
- **Persona Utama — Nara**:
  - **Profil**: Mahasiswa berusia 18–22 tahun.
  - **Perilaku**: Pemesan mandiri, memesan tiket melalui ponsel, membandingkan total harga dengan cermat.
  - **Kebutuhan**: Mengetahui perkiraan total sejak pencarian, memastikan tidak ada biaya tambahan tersembunyi, memahami manfaat layanan tambahan secara singkat, dan dapat mengubah pilihan layanan sebelum membayar.

## 4. Ruang Lingkup

### Dalam Ruang Lingkup (*In-Scope*)
- Beranda dengan pintu masuk pemesanan tiket pesawat.
- Pencarian rute (data ilustrasi Surabaya `SUB` → Denpasar `DPS`) dan pilihan tanggal keberangkatan (termasuk kondisi tanggal tanpa jadwal).
- Daftar hasil penerbangan dengan fitur pengurutan dan tampilan estimasi total awal.
- Halaman detail penerbangan dan ringkasan harga awal.
- Formulir data penumpang dengan validasi sisi server dan sisi klien.
- Halaman **Layanan Tambahan** (Asuransi Keterlambatan dan Pesan Mobil Bandara) tanpa pilihan bawaan, mewajibkan pilihan **Ya** atau **Tidak** sebelum melanjutkan.
- Halaman/tampilan **Detail Layanan**, **Rincian Biaya** (beserta riwayat perubahan terakhir), dan **Bantuan**.
- Halaman **Pembayaran** (simulasi) dengan batas waktu hitung mundur, pilihan metode pembayaran, tautan ubah layanan tambahan, serta simulasi kegagalan pembayaran.
- Halaman **Konfirmasi Pemesanan** beserta kode pemesanan.
- Halaman **Pesanan Saya** (riwayat pesanan sederhana berbasis sesi/database) dan **Profil** (ringkasan persona ilustrasi).

### Di Luar Ruang Lingkup (*Out-of-Scope*)
- Pemesanan Hotel, Kereta Api, atau sewa mobil di luar alur tiket pesawat.
- Integrasi payment gateway nyata, API maskapai/GDS nyata, dan penerbitan e-tiket resmi.
- Sistem registrasi/login pengguna nyata berbasis kata sandi atau OAuth.
- Pemesanan multi-penumpang, rute pulang-pergi, atau pemilihan kursi pesawat.

## 5. User Stories

- **US-01**: Sebagai pemesan, saya ingin melihat dan memilih rute serta tanggal keberangkatan agar bisa menemukan jadwal penerbangan yang tersedia.
- **US-02**: Sebagai pemesan yang sensitif harga, saya ingin melihat estimasi total (termasuk biaya layanan) sejak daftar hasil pencarian dan mengurutkan penerbangan berdasarkan harga termurah atau waktu paling pagi.
- **US-03**: Sebagai pemesan, saya ingin melihat jadwal alternatif jika tanggal yang saya pilih tidak memiliki penerbangan.
- **US-04**: Sebagai pemesan, saya ingin memeriksa detail penerbangan dan ringkasan harga sebelum mengisi data penumpang.
- **US-05**: Sebagai pemesan, saya ingin menerima pesan validasi yang jelas jika nama atau nomor ponsel yang saya masukkan tidak memenuhi format.
- **US-06**: Sebagai pemesan, saya ingin menentukan pilihan **Ya** atau **Tidak** secara sadar pada setiap layanan tambahan tanpa ada pilihan otomatis, agar saya tidak membayar layanan yang tidak saya butuhkan.
- **US-07**: Sebagai pemesan, saya ingin membaca detail manfaat layanan tambahan, rincian biaya lengkap, serta informasi bantuan jika saya bingung mengenai selisih harga.
- **US-08**: Sebagai pemesan, saya ingin meninjau ulang rincian biaya, mengubah layanan tambahan jika perlu, dan menyelesaikan simulasi pembayaran dalam batas waktu yang ditentukan.
- **US-09**: Sebagai pemesan, saya ingin dapat mencoba lagi atau memesan ulang tanpa kehilangan pilihan layanan jika simulasi pembayaran gagal.
- **US-10**: Sebagai pemesan, saya ingin melihat halaman konfirmasi yang jelas serta mengakses kembali pesanan saya di menu Pesanan Saya.

## 6. Kebutuhan Fungsional

- **FR-01 Pencarian Rute & Tanggal**: Sistem menampilkan rute asal Surabaya (`SUB`) dan tujuan Denpasar (`DPS`) serta minimal 3 opsi tanggal relatif dari hari ini (`+13`, `+14`, `+15` hari), dengan 1 penumpang dewasa kelas Ekonomi.
- **FR-02 Hasil Pencarian & Pengurutan**: Sistem menampilkan daftar penerbangan dari database pada tanggal yang tersedia (`+14` dan `+15`), mendukung pengurutan `Termurah` dan `Paling pagi`, serta menampilkan estimasi total (`harga tiket + biaya layanan Rp47.993`) pada setiap penerbangan. Jika tanggal kosong (`+13`), sistem menampilkan keterangan tidak ada penerbangan dan saran tanggal terdekat yang tersedia.
- **FR-03 Detail Penerbangan**: Sistem menampilkan ringkasan jadwal, maskapai, harga tiket, biaya layanan (`Rp47.993`), estimasi total, serta catatan bahwa layanan tambahan dipilih pada tahap berikutnya.
- **FR-04 Data Penumpang & Validasi**: Sistem menyediakan input nama lengkap dan nomor ponsel, memvalidasi nama minimal 3 huruf dan nomor ponsel 9–13 digit angka di server, serta mempertahankan isian saat pengguna kembali ke halaman ini.
- **FR-05 Layanan Tambahan (Keputusan Sadar)**:
  - Menampilkan dua layanan berbayar: **Asuransi Keterlambatan** (`Rp250.000/penumpang`, kompensasi hingga `Rp600.000` jika ditunda 90 menit) dan **Pesan Mobil Bandara** (mulai `Rp100.000`, kapasitas hingga 4 orang).
  - Status awal kedua layanan harus belum dipilih (`null`); tidak ada pilihan bawaan.
  - Pengguna harus memilih **Ya** atau **Tidak** untuk masing-masing layanan (atau memilih opsi menolak semua layanan).
  - Sistem menolak perpindahan ke pembayaran jika masih ada layanan yang belum dijawab dan memberi pesan penunjuk ke layanan yang belum dipilih.
  - Total biaya diperbarui dan disimpan ke database sesuai pilihan (`harga_tiket + asuransi + mobil + 47.993`).
- **FR-06 Detail Layanan, Rincian Biaya, & Bantuan**:
  - Pengguna dapat membuka informasi manfaat dan syarat ilustrasi setiap layanan, termasuk penegasan bahwa memilih **Tidak** tidak memengaruhi tiket utama.
  - Rincian biaya menampilkan komponen tiket, masing-masing layanan tambahan, biaya layanan, total akhir, dan catatan perubahan terakhir.
  - Halaman/panel bantuan menjelaskan cara mengubah layanan tambahan sebelum membayar dan asal selisih harga.
- **FR-07 Pembayaran (Simulasi) & Batas Waktu**:
  - Menampilkan batas waktu hitung mundur pembayaran (24 menit 59 detik) yang diverifikasi berdasarkan waktu kedaluwarsa di server.
  - Menyediakan tautan kembali ke halaman Layanan Tambahan dengan mempertahankan pilihan sebelumnya.
  - Menyediakan pilihan metode pembayaran (`Virtual Account`, `Dompet Digital`, `Kartu Kredit/Debit`), validasi metode wajib dipilih, serta opsi simulasi pembayaran gagal (`Coba lagi` dan `Pesan ulang`) sambil mempertahankan pilihan layanan.
- **FR-08 Konfirmasi Pemesanan**: Menampilkan status pemesanan berhasil, kode pemesanan, detail rute/tanggal/maskapai/jam, rincian biaya dibayar, dan metode pembayaran.
- **FR-09 Riwayat Pesanan Sederhana & Profil**: Halaman `Pesanan Saya` menampilkan daftar pesanan yang dibuat pada sesi aktif dari database; halaman `Profil` menampilkan informasi persona ilustrasi Nara.

## 7. Kebutuhan Non-Fungsional

- **NFR-01 Keamanan**:
  - Menggunakan PHP 8.x PDO dengan *prepared statements* untuk seluruh kueri database.
  - Proteksi CSRF pada seluruh formulir `POST` menggunakan token sesi dan `hash_equals`.
  - Validasi seluruh input di sisi server dan sanitasi output HTML menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
  - Konfigurasi sesi aman (`HttpOnly`, `SameSite=Lax`) serta pemisahan kredensial melalui variabel lingkungan dan `config/config.example.php` (tanpa kredensial asli di repositori).
- **NFR-02 Performa**: Halaman statis/PHP dirender ringan tanpa dependensi framework berat sehingga waktu muat cepat pada koneksi seluler.
- **NFR-03 Responsif**: Antarmuka dapat digunakan dengan nyaman mulai lebar layar ponsel `360px` hingga layar desktop.
- **NFR-04 Kompatibilitas**: Berjalan di browser modern (Chrome, Firefox, Edge, Safari) dan kompatibel dengan PHP 8.1+ serta MySQL 8.0 / MariaDB 10.6+.

## 8. Alur Pengguna Ringkas

Alur utama:
`Beranda -> Pencarian -> Hasil -> Detail Penerbangan -> Data Penumpang -> Layanan Tambahan -> Pembayaran -> Konfirmasi -> Pesanan Saya`

Titik keputusan utama dalam alur:
- **D1**: Apakah ada penerbangan pada tanggal yang dipilih? (jika tidak, sarankan tanggal terdekat).
- **D2**: Apakah ada tiket yang sesuai kebutuhan pengguna? (pengurutan Termurah / Paling pagi).
- **D3**: Apakah data penumpang valid? (nama >= 3 huruf, ponsel 9–13 digit).
- **D4**: Apakah pengguna memahami layanan tambahan? (akses detail layanan & bantuan).
- **D5**: Apakah setiap layanan tambahan sudah dijawab Ya atau Tidak?
- **D6/D7**: Apakah rincian biaya & total sesuai dan dapat diterima pengguna?
- **D8**: Apakah simulasi pembayaran berhasil atau gagal? (jika gagal, coba lagi atau pesan ulang).

## 9. Model Data

Basis data relasional MySQL/MariaDB menggunakan 7 tabel inti:
1. `airports`: daftar bandara (`code`, `city`, `name`).
2. `flights`: jadwal penerbangan ilustrasi (`flight_code`, `airline`, `origin_airport_id`, `destination_airport_id`, `flight_date_offset`, `departure_time`, `arrival_time`, `duration_minutes`, `transit_count`, `base_price`, `service_fee`, `seat_class`).
3. `bookings`: transaksi pemesanan per sesi (`booking_code`, `session_token`, `flight_id`, `flight_date`, `status`, `ticket_price`, `service_fee`, `addons_total`, `total_amount`, `payment_expires_at`).
4. `passengers`: data penumpang terhubung ke `bookings` (`booking_id`, `full_name`, `phone`, `passenger_type`).
5. `addons`: master layanan tambahan (`code`, `name`, `description`, `price`, `price_unit`, `terms_summary`).
6. `booking_addons`: keputusan eksplisit `yes`/`no` per pemesanan dan layanan (`booking_id`, `addon_id`, `decision`, `unit_price`).
7. `payments`: catatan simulasi pembayaran (`booking_id`, `method`, `amount`, `status`, `simulated_failure`, `paid_at`).

## 10. Daftar Halaman / Rute

| Rute | Halaman | Fungsi Singkat |
| --- | --- | --- |
| `/` (`?route=home`) | Beranda | Pintu masuk pemesanan tiket pesawat & menu utama |
| `/search` (`?route=search`) | Pencarian | Pemilihan tanggal keberangkatan rute SUB → DPS |
| `/results` (`?route=results`) | Hasil Pencarian | Daftar penerbangan, pengurutan, atau pesan tanggal kosong |
| `/flight` (`?route=detail`) | Detail Penerbangan | Informasi penerbangan & ringkasan harga awal |
| `/passenger` (`?route=passenger`) | Data Penumpang | Input dan validasi nama lengkap & nomor ponsel |
| `/addons` (`?route=addons`) | Layanan Tambahan | Pilihan wajib Ya/Tidak untuk asuransi & mobil bandara |
| `/addons/detail` (`?route=addon-detail`) | Detail Layanan | Manfaat dan syarat ilustrasi layanan tambahan |
| `/cost-breakdown` (`?route=cost-breakdown`) | Rincian Biaya | Rincian tiap komponen biaya & perubahan terakhir |
| `/payment` (`?route=payment`) | Pembayaran | Batas waktu bayar, metode bayar, & simulasi gagal |
| `/confirmation` (`?route=confirmation`) | Konfirmasi | Bukti pemesanan berhasil & kode `TRV-DEMO-001` |
| `/help` (`?route=help`) | Bantuan | Panduan perubahan layanan & penjelasan selisih harga |
| `/orders` (`?route=orders`) | Pesanan Saya | Daftar pesanan selesai pada sesi aktif |
| `/profile` (`?route=profile`) | Profil | Profil persona ilustrasi Nara |

## 11. Asumsi dan Risiko

- **Asumsi**: Seluruh jadwal penerbangan, tarif tiket, biaya layanan, dan proses pembayaran merupakan simulasi edukasi tanpa koneksi sistem eksternal. Satu pemesanan diasumsikan untuk 1 penumpang dewasa kelas Ekonomi sekali jalan.
- **Risiko**:
  - Pengguna yang terbiasa melewatkan halaman layanan tambahan bisa merasa tertahan jika instruksi alasan pemilihan wajib kurang jelas.
  - Sesi browser yang kedaluwarsa atau database yang belum di-seed akan menghalangi alur pemesanan.

## 12. Rencana Rilis

- **v0.1.0**: Struktur proyek PHP 8.x, konfigurasi environment, skema database (`schema.sql`), dan data awal (`seed.sql`).
- **v0.2.0**: Alur Beranda, Pencarian, Hasil (termasuk kondisi kosong & pengurutan), Detail Penerbangan, dan Data Penumpang beserta validasi server-side.
- **v0.3.0**: Layanan Tambahan (keputusan sadar Ya/Tidak), Detail Layanan, Rincian Biaya, Bantuan, Pembayaran simulasi + countdown + simulasi gagal, Konfirmasi, Pesanan Saya, dan Profil.
- **v0.4.0**: Pengujian alur penuh di browser, perbaikan bug, dukungan Docker, dan deployment publik.

---

## Cara Menjalankan di Lokal

### Opsi 1: Docker Compose (Disarankan)
```bash
docker compose up --build
```
Lalu buka `http://localhost:8080`. Database MariaDB akan otomatis membuat tabel (`database/schema.sql`) dan mengisi data awal (`database/seed.sql`).

### Opsi 2: PHP 8.x + MySQL/MariaDB Lokal
1. Buat database MySQL/MariaDB baru (misalnya `tiket_prd_only`).
2. Impor skema dan data awal:
   ```bash
   mysql -u root -p tiket_prd_only < database/schema.sql
   mysql -u root -p tiket_prd_only < database/seed.sql
   ```
3. Salin `config/config.example.php` menjadi `config/config.php` dan sesuaikan kredensial database Anda (atau atur variabel lingkungan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`).
4. Jalankan server PHP bawaan:
   ```bash
   php -S localhost:8000 -t public
   ```
5. Buka `http://localhost:8000` di browser.

## Cara Deploy ke Hosting Publik (PHP + MySQL / Docker)

1. **Menggunakan Docker (Railway / Render / Koyeb / Fly.io)**:
   - Buat proyek baru dari repositori GitHub `tiket-prd-only` dan tambahkan layanan database **MySQL** atau **MariaDB**.
   - Impor `database/schema.sql` dan `database/seed.sql` ke database tersebut.
   - Atur environment variables pada layanan web: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_ENV=production`.
   - Layanan akan membangun image dari `Dockerfile` dan menjalankan aplikasi PHP 8.2 + Apache pada port `80`.
2. **Menggunakan Shared Hosting PHP + MySQL (InfinityFree / Alwaysdata / cPanel)**:
   - Unggah isi repositori, arahkan *Document Root* ke folder `public/` (atau sesuaikan path pada `index.php`), buat database MySQL, impor `database/schema.sql` dan `database/seed.sql`, lalu isi `config/config.php` dari `config/config.example.php`.
