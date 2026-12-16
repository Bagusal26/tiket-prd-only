# Changelog

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.0.0/).

## [Unreleased]
### TODO
- Pengujian alur penuh di browser pada lingkungan PHP + MySQL aktif setelah hosting/server lokal tersedia.
- Publikasi repositori GitHub `tiket-prd-only` dan pengisian URL website live di bagian atas `README.md`.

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
