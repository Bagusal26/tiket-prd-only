# Changelog

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.0.0/).

## [0.4.0] - 2026-12-17
### Ditambahkan & Diperbaiki
- Dukungan lingkungan Railway pada `Dockerfile` (listener Apache dinamis `${PORT:-80}`), `config/config.example.php` (dukungan variabel bawaan `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD`), serta inisialisasi skema & seed otomatis saat tabel `airports` belum ada di `src/db.php`.
- Deploy publik PHP 8.2 + MySQL aktif tanpa login di `https://tiket-prd-only-production.up.railway.app` dan dicantumkan di bagian atas `README.md`.
- Pengujian alur penuh di browser headless (Edge Chromium 360x700 via Playwright, HTTP 200 OK, 0 console error): alur Beranda -> Pencarian (+13 kosong + saran +14) -> Hasil (urut Termurah/Paling pagi) -> Detail -> Penumpang (validasi error & simpan) -> Layanan Tambahan -> Rincian Biaya -> Pembayaran (timer 24:xx, simulasi gagal & Coba lagi) -> Konfirmasi (`TRV-DEMO-*`) -> Pesanan Saya terverifikasi berjalan end-to-end.
- Pengukuran metrik: Lighthouse Mobile (Performance 100, Accessibility 94, Best Practices 100) dan W3C Nu HTML Validator (0 error di Beranda & Hasil, 3 error elemen `div` di dalam `label` pada Pencarian).

## [0.3.0] - 2026-12-16
### Ditambahkan
- Alur layanan tambahan sadar (`addons.php`): kedua layanan dimulai tanpa pilihan bawaan (`null`), wajib memilih Ya atau Tidak per layanan, tersedia tombol cepat tolak semua, serta validasi server-side dengan pesan error spesifik jika ada layanan yang belum dijawab.
- Halaman pendukung `addon-detail`, `cost-breakdown` (menampilkan komponen biaya dan catatan perubahan terakhir), dan `help` (panduan cara mengubah layanan dan asal selisih harga).
- Halaman pembayaran simulasi (`payment.php`) dengan batas waktu hitung mundur berbasis timestamp server, tautan kembali ke layanan tambahan, toggle simulasi gagal (`Coba lagi` dan `Pesan ulang`), serta konfirmasi pemesanan (`confirmation.php`).
- Halaman `orders.php` (Pesanan Saya per sesi) dan `profile.php` (profil persona ilustrasi Nara).
- Keputusan desain mandiri (diambil hanya dari PRD): antarmuka kartu bertingkat dengan palet biru-netral bersih, indikator 3 langkah di atas konten, navigasi bawah mobile-friendly pada halaman utama, serta panel ringkasan harga yang selalu terlihat sebelum tombol lanjut/bayar.

## [0.2.0] - 2026-12-16
### Ditambahkan
- Front controller (`public/index.php`) dengan dukungan routing rute bersih maupun query parameter `?route=`.
- Alur Beranda (`home.php`), Pencarian (`search.php`), Hasil (`results.php`) dengan pengurutan `Termurah`/`Paling pagi` dan saran tanggal terdekat untuk tanggal kosong `+13 hari`, Detail Penerbangan (`detail.php`), serta Data Penumpang (`passenger.php`) dengan validasi nama (>= 3 huruf) dan nomor ponsel (9–13 digit).
- Gaya CSS responsif (`public/assets/style.css`) untuk lebar `360px` ponsel hingga desktop.

## [0.1.0] - 2026-12-16
### Ditambahkan
- PRD lengkap (bagian 1–12) di `README.md` berdasarkan konteks proyek.
- Skema database MySQL/MariaDB (`database/schema.sql`) untuk 7 tabel: `airports`, `flights`, `bookings`, `passengers`, `addons`, `booking_addons`, dan `payments`.
- Data ilustrasi awal (`database/seed.sql`) untuk rute `SUB` → `DPS`, 4 jadwal penerbangan pada `+14` dan `+15` hari (tanggal `+13` sengaja dikosongkan), serta 2 layanan tambahan (`Asuransi Keterlambatan` dan `Pesan Mobil Bandara`).
- Lapisan konfigurasi (`config/config.example.php`), koneksi PDO (`src/db.php`), utilitas sesi/CSRF/escape (`src/security.php`), dan konfigurasi `Dockerfile` + `docker-compose.yml` + `.gitignore`.
