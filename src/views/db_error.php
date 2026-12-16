<?php

declare(strict_types=1);

/** @var string|null $dbError */
?>
<section class="card">
  <h1 style="margin:0;font-size:18px;">Koneksi Database Belum Siap</h1>
  <p style="margin:0;">
    Aplikasi belum dapat terhubung ke database MySQL/MariaDB. Pastikan database
    sudah berjalan serta berkas <code>database/schema.sql</code> dan
    <code>database/seed.sql</code> sudah diimpor.
  </p>
  <div class="muted-note">
    Salin <code>config/config.example.php</code> menjadi
    <code>config/config.php</code> atau atur variabel lingkungan
    <code>DB_HOST</code>, <code>DB_PORT</code>, <code>DB_NAME</code>,
    <code>DB_USER</code>, dan <code>DB_PASS</code>.
  </div>
  <?php if (!empty($dbError) && (getenv('APP_ENV') ?: 'development') !== 'production'): ?>
    <div class="alert-error">Detail (mode pengembangan): <?= e($dbError) ?></div>
  <?php endif; ?>
</section>
