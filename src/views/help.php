<?php

declare(strict_types=1);

/** @var string $backRoute */
?>
<section class="card">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;">Bantuan Pemesanan</h1>
    <span class="badge">Panduan</span>
  </div>

  <div class="card-muted">
    <strong>Cara mengubah layanan tambahan</strong>
    <div>
      Ubah pilihan Ya atau Tidak pada halaman <em>Layanan Tambahan</em>
      sebelum menyelesaikan pembayaran. Anda juga dapat menekan tautan
      <em>Ubah layanan tambahan</em> di halaman Pembayaran.
    </div>
  </div>

  <div class="card-muted">
    <strong>Asal selisih harga total</strong>
    <div>
      Buka tautan <em>Lihat rincian biaya</em> pada halaman Layanan Tambahan
      atau Pembayaran untuk melihat rincian harga tiket, layanan tambahan yang
      dipilih, serta biaya layanan Rp47.993 beserta catatan perubahan terakhir.
    </div>
  </div>

  <a class="btn btn-primary btn-full" href="<?= e(route_url($backRoute)) ?>">
    Kembali
  </a>
</section>
