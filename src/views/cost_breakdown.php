<?php

declare(strict_types=1);

/** @var array<string, mixed> $booking */
/** @var array<int, array<string, mixed>> $addons */
/** @var string $fromRoute */
$decisions = is_array($booking['addon_decisions'] ?? null) ? $booking['addon_decisions'] : [];
?>
<section class="card">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;">Rincian Biaya</h1>
    <span class="badge">Transparansi Harga</span>
  </div>

  <div class="row-between">
    <span>Tiket pergi (<?= e((string) $booking['origin_code']) ?> &rarr; <?= e((string) $booking['destination_code']) ?>)</span>
    <span><?= e(format_rp((int) $booking['ticket_price'])) ?></span>
  </div>

  <?php foreach ($addons as $addon): ?>
    <?php
      $aid = (int) $addon['id'];
      $decision = $decisions[$aid] ?? null;
    ?>
    <div class="row-between">
      <span><?= e((string) $addon['name']) ?></span>
      <span>
        <?php if ($decision === 'yes'): ?>
          <?= e(format_rp((int) $addon['price'])) ?>
        <?php elseif ($decision === 'no'): ?>
          Tidak ditambahkan
        <?php else: ?>
          Belum dipilih
        <?php endif; ?>
      </span>
    </div>
  <?php endforeach; ?>

  <div class="row-between">
    <span>Biaya layanan</span>
    <span><?= e(format_rp((int) $booking['service_fee'])) ?></span>
  </div>

  <hr class="divider">

  <div class="row-between total-row">
    <span>Total</span>
    <span><?= e(format_rp((int) $booking['total_amount'])) ?></span>
  </div>

  <div class="card-muted" style="font-size:13px;">
    <div>
      <strong>Perubahan terakhir:</strong>
      <?= e((string) $booking['last_change_note']) ?>
    </div>
    <div class="muted-note">
      Biaya layanan Rp47.993 merupakan biaya pemrosesan platform (ilustrasi)
      yang telah dihitung sejak estimasi hasil pencarian.
    </div>
  </div>

  <a class="btn btn-primary btn-full" href="<?= e(route_url($fromRoute)) ?>">
    Kembali
  </a>
</section>
