<?php

declare(strict_types=1);

/** @var array<string, mixed> $flight */
/** @var array<int, array{offset:int,iso:string,short:string,full:string,has_flights:bool}> $dateOptions */
/** @var int $selectedOffset */
$activeDate = $dateOptions[$selectedOffset];
$dep = substr((string) $flight['departure_time'], 0, 5);
$arr = substr((string) $flight['arrival_time'], 0, 5);
$basePrice = (int) $flight['base_price'];
$serviceFee = (int) $flight['service_fee'];
$estTotal = $basePrice + $serviceFee;
?>
<section class="card">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;">Detail Penerbangan</h1>
    <a href="<?= e(route_url('results', ['offset' => $selectedOffset])) ?>">Kembali ke Hasil</a>
  </div>

  <div>
    <strong><?= e((string) $flight['origin_city']) ?> (<?= e((string) $flight['origin_code']) ?>) &rarr; <?= e((string) $flight['destination_city']) ?> (<?= e((string) $flight['destination_code']) ?>)</strong>
    <div class="muted-note"><?= e($activeDate['full']) ?></div>
  </div>

  <div style="font-size:18px;font-weight:800;"><?= e($dep) ?> &rarr; <?= e($arr) ?></div>
  <div class="muted-note">
    <?= e((string) $flight['airline']) ?> (<?= e((string) $flight['flight_code']) ?>)
    &middot; <?= e((string) $flight['transit_count']) ?> transit
    &middot; <?= e(format_duration((int) $flight['duration_minutes'])) ?>
    &middot; 1 penumpang dewasa &middot; <?= e((string) $flight['seat_class']) ?>
  </div>
</section>

<section class="card">
  <h2 style="margin:0;font-size:16px;">Ringkasan Harga</h2>
  <div class="row-between">
    <span>Tiket penerbangan</span>
    <span><?= e(format_rp($basePrice)) ?></span>
  </div>
  <div class="row-between">
    <span>Biaya layanan</span>
    <span><?= e(format_rp($serviceFee)) ?></span>
  </div>
  <hr class="divider">
  <div class="row-between total-row">
    <span>Estimasi total</span>
    <span><?= e(format_rp($estTotal)) ?></span>
  </div>
  <div class="muted-note">
    Belum termasuk layanan tambahan yang dapat Anda pilih pada langkah berikutnya.
  </div>
</section>

<form method="post" action="<?= e(route_url('detail')) ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="select_flight">
  <input type="hidden" name="flight_id" value="<?= e((int) $flight['id']) ?>">
  <input type="hidden" name="offset" value="<?= e($selectedOffset) ?>">
  <button type="submit" class="btn btn-primary btn-full">Pilih Tiket Ini</button>
</form>
