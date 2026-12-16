<?php

declare(strict_types=1);
?>
<section class="card">
  <h1 style="margin:0;font-size:20px;">Pemesanan Tiket Pesawat</h1>
  <p style="margin:0;color:var(--text-muted);">
    Aplikasi simulasi pemesanan tiket pesawat dengan pemilihan layanan tambahan
    secara sadar serta rincian biaya transparan. Seluruh data rute, harga, dan
    pembayaran bersifat ilustrasi.
  </p>
  <div class="actions-bar">
    <a class="btn btn-primary" href="<?= e(route_url('search')) ?>">
      Cari Tiket Pesawat (SUB &rarr; DPS)
    </a>
    <a class="btn btn-secondary" href="<?= e(route_url('orders')) ?>">
      Lihat Pesanan Saya
    </a>
  </div>
</section>

<section class="card-muted">
  <strong>Ringkasan Alur Simulasi</strong>
  <div class="muted-note">
    Beranda &rarr; Pencarian &rarr; Hasil &rarr; Detail Penerbangan &rarr; Data
    Penumpang &rarr; Layanan Tambahan &rarr; Pembayaran &rarr; Konfirmasi.
  </div>
  <div>
    <form method="post" action="<?= e(route_url('home')) ?>" style="margin:0;">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="reset_draft">
      <button type="submit" class="btn btn-secondary">Mulai Ulang Sesi</button>
    </form>
  </div>
</section>
