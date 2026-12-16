<?php

declare(strict_types=1);

/** @var array<string, mixed> $booking */
/** @var array<int, array<string, mixed>> $addons */
/** @var int $remainingSeconds */
/** @var string|null $paymentFailedMsg */
$decisions = is_array($booking['addon_decisions'] ?? null) ? $booking['addon_decisions'] : [];
$mins = intdiv($remainingSeconds, 60);
$secs = $remainingSeconds % 60;
$countdownText = sprintf('%02d:%02d', $mins, $secs);
$methods = [
    'Virtual Account' => 'Transfer melalui nomor Virtual Account (simulasi)',
    'Dompet Digital' => 'Pembayaran saldo dompet elektronik (simulasi)',
    'Kartu Kredit/Debit' => 'Pembayaran kartu berlogo Visa/Mastercard (simulasi)',
];
?>
<div class="step-bar" aria-label="Tahapan pemesanan">
  <div class="step-item is-done">1. Data Penumpang</div>
  <div class="step-item is-done">2. Layanan Tambahan</div>
  <div class="step-item is-active">3. Pembayaran</div>
</div>

<?php if (!empty($paymentFailedMsg)): ?>
  <section class="alert-error" role="alert">
    <div><strong>Pembayaran Gagal (Simulasi)</strong></div>
    <div><?= e((string) $paymentFailedMsg) ?></div>
    <div class="actions-bar" style="margin-top:8px;">
      <a class="btn btn-primary" href="<?= e(route_url('payment')) ?>">Coba lagi</a>
      <a class="btn btn-secondary" href="<?= e(route_url('results', ['offset' => (int) $booking['flight_date_offset']])) ?>">Pesan ulang</a>
    </div>
  </section>
<?php endif; ?>

<section class="card-muted">
  <div class="row-between">
    <strong>Batas waktu pembayaran</strong>
    <strong id="js-countdown">Bayar dalam <?= e($countdownText) ?></strong>
  </div>
</section>

<section class="card">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;">Pembayaran</h1>
    <a href="<?= e(route_url('addons')) ?>">Ubah layanan tambahan</a>
  </div>

  <div class="row-between">
    <span>Tiket pergi (<?= e((string) $booking['airline']) ?> <?= e((string) $booking['flight_code']) ?>)</span>
    <span><?= e(format_rp((int) $booking['ticket_price'])) ?></span>
  </div>

  <?php foreach ($addons as $addon): ?>
    <?php $aid = (int) $addon['id']; ?>
    <div class="row-between">
      <span><?= e((string) $addon['name']) ?></span>
      <span>
        <?= ($decisions[$aid] ?? 'no') === 'yes' ? e(format_rp((int) $addon['price'])) : 'Tidak ditambahkan' ?>
      </span>
    </div>
  <?php endforeach; ?>

  <div class="row-between">
    <span>Biaya layanan</span>
    <span><?= e(format_rp((int) $booking['service_fee'])) ?></span>
  </div>

  <hr class="divider">

  <div class="row-between total-row">
    <span>Total pembayaran</span>
    <span><?= e(format_rp((int) $booking['total_amount'])) ?></span>
  </div>
  <div>
    <a href="<?= e(route_url('cost-breakdown', ['from' => 'payment'])) ?>">Lihat rincian biaya lengkap &gt;</a>
  </div>
</section>

<form method="post" action="<?= e(route_url('payment')) ?>" class="card">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="process_payment">

  <strong style="font-size:15px;">Pilih Metode Pembayaran</strong>
  <div class="field-group" role="radiogroup" aria-label="Metode pembayaran">
    <?php foreach ($methods as $methodName => $methodDesc): ?>
      <label class="radio-card">
        <input type="radio" name="payment_method" value="<?= e($methodName) ?>">
        <div>
          <div style="font-weight:700;"><?= e($methodName) ?></div>
          <div class="muted-note"><?= e($methodDesc) ?></div>
        </div>
      </label>
    <?php endforeach; ?>
  </div>

  <label class="radio-card" style="background:var(--surface-muted);">
    <input type="checkbox" name="simulate_failure" value="1">
    <span>Simulasikan pembayaran gagal (untuk pengujian alur gagal &amp; coba lagi)</span>
  </label>

  <div class="actions-bar">
    <a href="<?= e(route_url('help', ['from' => 'payment'])) ?>">Butuh bantuan? &gt;</a>
    <button type="submit" class="btn btn-primary">Bayar Sekarang</button>
  </div>
</form>

<script>
(function () {
  var remaining = <?= (int) $remainingSeconds ?>;
  var el = document.getElementById('js-countdown');
  if (!el) return;

  var timer = window.setInterval(function () {
    remaining -= 1;
    if (remaining <= 0) {
      window.clearInterval(timer);
      el.textContent = 'Waktu habis (00:00)';
      return;
    }
    var m = Math.floor(remaining / 60);
    var s = remaining % 60;
    el.textContent = 'Bayar dalam ' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
  }, 1000);
})();
</script>
