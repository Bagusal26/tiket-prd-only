<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $orders */
/** @var array<int, array<string, mixed>> $addons */
?>
<section class="card-muted">
  <h1 style="margin:0;font-size:18px;">Pesanan Saya</h1>
  <div class="muted-note">
    Menampilkan pesanan tersimpan pada database untuk sesi browser aktif
    (data ilustrasi).
  </div>
</section>

<?php if (count($orders) === 0): ?>
  <section class="card">
    <strong>Belum ada pesanan selesai di sesi ini.</strong>
    <div class="muted-note">
      Selesaikan alur pemesanan hingga pembayaran untuk melihat bukti pesanan
      di halaman ini.
    </div>
    <a class="btn btn-primary" href="<?= e(route_url('search')) ?>">Cari Tiket Pesawat</a>
  </section>
<?php else: ?>
  <?php foreach ($orders as $order): ?>
    <?php
      $decisions = is_array($order['addon_decisions'] ?? null) ? $order['addon_decisions'] : [];
      $dep = substr((string) $order['departure_time'], 0, 5);
      $arr = substr((string) $order['arrival_time'], 0, 5);
    ?>
    <article class="card">
      <div class="row-between">
        <strong><?= e((string) $order['booking_code']) ?></strong>
        <span class="badge badge-primary">BERHASIL</span>
      </div>
      <div>
        <strong><?= e((string) $order['origin_code']) ?> &rarr; <?= e((string) $order['destination_code']) ?></strong>
        &middot; <?= e((string) $order['flight_date']) ?>
      </div>
      <div class="muted-note">
        <?= e((string) $order['airline']) ?> (<?= e((string) $order['flight_code']) ?>)
        &middot; <?= e($dep) ?> &rarr; <?= e($arr) ?>
      </div>
      <?php if (!empty($order['passenger_name'])): ?>
        <div class="muted-note">Penumpang: <?= e((string) $order['passenger_name']) ?></div>
      <?php endif; ?>

      <hr class="divider">

      <?php foreach ($addons as $addon): ?>
        <?php $aid = (int) $addon['id']; ?>
        <div class="row-between" style="font-size:13px;">
          <span><?= e((string) $addon['name']) ?></span>
          <span><?= ($decisions[$aid] ?? 'no') === 'yes' ? 'Ditambahkan' : 'Tidak ditambahkan' ?></span>
        </div>
      <?php endforeach; ?>

      <div class="row-between total-row">
        <span>Total dibayar</span>
        <span><?= e(format_rp((int) $order['total_amount'])) ?></span>
      </div>
      <div class="muted-note">Metode: <?= e((string) ($order['payment_method'] ?: '-')) ?></div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
