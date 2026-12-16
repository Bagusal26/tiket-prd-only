<?php

declare(strict_types=1);

/** @var array<string, mixed> $booking */
/** @var array<int, array<string, mixed>> $addons */
$decisions = is_array($booking['addon_decisions'] ?? null) ? $booking['addon_decisions'] : [];
$addedCount = 0;
$answeredCount = 0;
$addonsTotal = 0;

foreach ($addons as $addon) {
    $aid = (int) $addon['id'];
    if (isset($decisions[$aid])) {
        $answeredCount++;
        if ($decisions[$aid] === 'yes') {
            $addedCount++;
            $addonsTotal += (int) $addon['price'];
        }
    }
}

$ticketPrice = (int) $booking['ticket_price'];
$serviceFee = (int) $booking['service_fee'];
$grandTotal = $ticketPrice + $serviceFee + $addonsTotal;
?>
<div class="step-bar" aria-label="Tahapan pemesanan">
  <div class="step-item is-done">1. Data Penumpang</div>
  <div class="step-item is-active">2. Layanan Tambahan</div>
  <div class="step-item">3. Pembayaran</div>
</div>

<section class="card-muted">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;">Layanan Tambahan (Berbayar)</h1>
    <a href="<?= e(route_url('passenger')) ?>">Kembali ke Data Penumpang</a>
  </div>
  <p style="margin:0;">
    Tentukan pilihan <strong>Ya</strong> atau <strong>Tidak</strong> untuk
    setiap layanan berikut. Tiket utama Anda tetap aman jika memilih Tidak.
  </p>
  <div class="row-between" style="font-size:13px;">
    <span>Layanan ditambahkan: <strong id="js-added-count"><?= e($addedCount) ?> dari <?= e(count($addons)) ?></strong></span>
    <span>Sudah dijawab: <strong id="js-answered-count"><?= e($answeredCount) ?> dari <?= e(count($addons)) ?></strong></span>
    <span>Tambahan biaya: <strong id="js-addons-total"><?= $addonsTotal === 0 ? 'Rp0' : '+' . e(format_rp($addonsTotal)) ?></strong></span>
  </div>
</section>

<form method="post" action="<?= e(route_url('addons')) ?>" class="field-group" style="gap:12px;" id="addons-form">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save_addons">

  <?php foreach ($addons as $addon): ?>
    <?php
      $aid = (int) $addon['id'];
      $price = (int) $addon['price'];
      $choice = $decisions[$aid] ?? null;
    ?>
    <section class="card <?= $choice === 'yes' ? 'card-selected' : '' ?>" data-addon-card="<?= e($aid) ?>" data-addon-price="<?= e($price) ?>">
      <div class="row-between">
        <strong style="font-size:16px;"><?= e((string) $addon['name']) ?></strong>
        <?php if ($choice === 'yes'): ?>
          <span class="badge badge-primary">DITAMBAHKAN &middot; +<?= e(format_rp($price)) ?></span>
        <?php elseif ($choice === 'no'): ?>
          <span class="badge">TIDAK DITAMBAHKAN</span>
        <?php else: ?>
          <span class="badge">BELUM DIPILIH</span>
        <?php endif; ?>
      </div>

      <div style="font-weight:700;font-size:14px;">
        <?= e(format_rp($price)) ?> <span class="muted-note">(<?= e((string) $addon['price_unit']) ?>)</span>
      </div>
      <div class="muted-note"><?= e((string) $addon['description']) ?></div>

      <div>
        <a href="<?= e(route_url('addon-detail', ['id' => $aid])) ?>">Lihat detail layanan &gt;</a>
      </div>

      <div class="field-group" role="radiogroup" aria-label="Pilihan <?= e((string) $addon['name']) ?>">
        <label class="radio-card">
          <input
            type="radio"
            name="addon[<?= e($aid) ?>]"
            value="yes"
            <?= $choice === 'yes' ? 'checked' : '' ?>
          >
          <span><strong>Ya, tambahkan</strong> (+<?= e(format_rp($price)) ?>)</span>
        </label>
        <label class="radio-card">
          <input
            type="radio"
            name="addon[<?= e($aid) ?>]"
            value="no"
            <?= $choice === 'no' ? 'checked' : '' ?>
          >
          <span><strong>Tidak, terima kasih</strong> (tiket tidak terpengaruh)</span>
        </label>
      </div>
    </section>
  <?php endforeach; ?>

  <button
    type="submit"
    name="submit_mode"
    value="reject_all"
    class="btn btn-outline-danger btn-full"
  >
    Tidak untuk semua layanan
  </button>

  <section class="card">
    <div class="row-between">
      <div>
        <div class="muted-note">Total sementara (1 penumpang)</div>
        <div style="font-size:20px;font-weight:800;" id="js-grand-total"><?= e(format_rp($grandTotal)) ?></div>
        <div class="actions-bar" style="justify-content:flex-start;gap:14px;margin-top:4px;">
          <a href="<?= e(route_url('cost-breakdown', ['from' => 'addons'])) ?>">Lihat rincian biaya &gt;</a>
          <a href="<?= e(route_url('help', ['from' => 'addons'])) ?>">Butuh bantuan? &gt;</a>
        </div>
      </div>
      <button
        type="submit"
        name="submit_mode"
        value="continue"
        class="btn btn-primary"
        id="js-continue-btn"
      >
        Lanjut ke Pembayaran
      </button>
    </div>
  </section>
</form>

<script>
(function () {
  var baseTotal = <?= (int) ($ticketPrice + $serviceFee) ?>;
  var totalAddonsCount = <?= (int) count($addons) ?>;
  var cards = document.querySelectorAll('[data-addon-card]');
  var addedEl = document.getElementById('js-added-count');
  var answeredEl = document.getElementById('js-answered-count');
  var addonsTotalEl = document.getElementById('js-addons-total');
  var grandTotalEl = document.getElementById('js-grand-total');

  function formatRp(num) {
    return 'Rp' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function refreshSummary() {
    var added = 0;
    var answered = 0;
    var addonsTotal = 0;

    cards.forEach(function (card) {
      var price = parseInt(card.getAttribute('data-addon-price') || '0', 10);
      var checked = card.querySelector('input[type="radio"]:checked');
      card.classList.remove('card-selected');
      if (checked) {
        answered += 1;
        if (checked.value === 'yes') {
          added += 1;
          addonsTotal += price;
          card.classList.add('card-selected');
        }
      }
    });

    if (addedEl) addedEl.textContent = added + ' dari ' + totalAddonsCount;
    if (answeredEl) answeredEl.textContent = answered + ' dari ' + totalAddonsCount;
    if (addonsTotalEl) addonsTotalEl.textContent = addonsTotal === 0 ? 'Rp0' : '+' + formatRp(addonsTotal);
    if (grandTotalEl) grandTotalEl.textContent = formatRp(baseTotal + addonsTotal);
  }

  cards.forEach(function (card) {
    card.querySelectorAll('input[type="radio"]').forEach(function (radio) {
      radio.addEventListener('change', refreshSummary);
    });
  });
})();
</script>
