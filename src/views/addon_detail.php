<?php

declare(strict_types=1);

/** @var array<string, mixed> $addon */
?>
<section class="card">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;"><?= e((string) $addon['name']) ?></h1>
    <span class="badge">Detail Layanan</span>
  </div>

  <div class="card-muted">
    <strong>Biaya:</strong> <?= e(format_rp((int) $addon['price'])) ?>
    (<?= e((string) $addon['price_unit']) ?>)
  </div>

  <div>
    <strong>Manfaat &amp; Ketentuan (Ilustrasi):</strong>
    <p style="margin:6px 0 0;"><?= e((string) $addon['terms_summary']) ?></p>
  </div>

  <div class="card-muted" style="font-weight:700;">
    Memilih &ldquo;Tidak&rdquo; tidak memengaruhi tiket penerbangan Anda.
  </div>

  <a class="btn btn-primary btn-full" href="<?= e(route_url('addons')) ?>">
    Kembali ke Layanan Tambahan
  </a>
</section>
