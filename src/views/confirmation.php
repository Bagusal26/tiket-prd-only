<?php

declare(strict_types=1);

/** @var array<string, mixed> $booking */
/** @var array<int, array<string, mixed>> $addons */
$decisions = is_array($booking['addon_decisions'] ?? null) ? $booking['addon_decisions'] : [];
$dep = substr((string) $booking['departure_time'], 0, 5);
$arr = substr((string) $booking['arrival_time'], 0, 5);
?>
<section class="card" style="text-align:center;align-items:center;">
  <span class="badge badge-primary">PEMESANAN BERHASIL</span>
  <h1 style="margin:0;font-size:20px;">Tiket Berhasil Dipesan (Simulasi)</h1>
  <div>Kode Pemesanan: <strong><?= e((string) $booking['booking_code']) ?></strong></div>
  <?php if (!empty($booking['passenger_name'])): ?>
    <div class="muted-note">Penumpang: <strong><?= e((string) $booking['passenger_name']) ?></strong></div>
  <?php endif; ?>
</section>

<section class="card">
  <strong style="font-size:15px;">Detail Penerbangan</strong>
  <div>
    <strong><?= e((string) $booking['origin_city']) ?> (<?= e((string) $booking['origin_code']) ?>) &rarr; <?= e((string) $booking['destination_city']) ?> (<?= e((string) $booking['destination_code']) ?>)</strong>
  </div>
  <div class="muted-note">
    Tanggal: <?= e((string) $booking['flight_date']) ?> &middot; <?= e((string) $booking['airline']) ?> (<?= e((string) $booking['flight_code']) ?>)
  </div>
  <div>Jam: <strong><?= e($dep) ?> &rarr; <?= e($arr) ?></strong> (<?= e((string) $booking['transit_count']) ?> transit)</div>
</section>

<section class="card">
  <strong style="font-size:15px;">Rincian Biaya Dibayar</strong>
  <div class="row-between">
    <span>Tiket pergi</span>
    <span><?= e(format_rp((int) $booking['ticket_price'])) ?></span>
  </div>
  <?php foreach ($addons as $addon): ?>
    <?php $aid = (int) $addon['id']; ?>
    <div class="row-between">
      <span><?= e((string) $addon['name']) ?></span>
      <span><?= ($decisions[$aid] ?? 'no') === 'yes' ? e(format_rp((int) $addon['price'])) : 'Tidak ditambahkan' ?></span>
    </div>
  <?php endforeach; ?>
  <div class="row-between">
    <span>Biaya layanan</span>
    <span><?= e(format_rp((int) $booking['service_fee'])) ?></span>
  </div>
  <hr class="divider">
  <div class="row-between total-row">
    <span>Total dibayar</span>
    <span><?= e(format_rp((int) $booking['total_amount'])) ?></span>
  </div>
  <div class="row-between muted-note">
    <span>Metode pembayaran</span>
    <strong><?= e((string) ($booking['payment_method'] ?: '-')) ?></strong>
  </div>
</section>

<div class="actions-bar">
  <a class="btn btn-secondary" href="<?= e(route_url('orders')) ?>">Lihat di Pesanan Saya</a>
  <a class="btn btn-secondary" href="<?= e(route_url('help', ['from' => 'confirmation'])) ?>">Butuh bantuan?</a>
  <a class="btn btn-primary" href="<?= e(route_url('home')) ?>">Kembali ke Beranda</a>
</div>
