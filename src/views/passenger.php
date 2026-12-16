<?php

declare(strict_types=1);

/** @var array<string, mixed> $booking */
/** @var array{full_name?:string,phone?:string} $errors */
/** @var array{full_name?:string,phone?:string} $old */
?>
<div class="step-bar" aria-label="Tahapan pemesanan">
  <div class="step-item is-active">1. Data Penumpang</div>
  <div class="step-item">2. Layanan Tambahan</div>
  <div class="step-item">3. Pembayaran</div>
</div>

<section class="card">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;">Data Penumpang</h1>
    <a href="<?= e(route_url('detail', ['flight_id' => (int) $booking['flight_id'], 'offset' => (int) $booking['flight_date_offset']])) ?>">
      Kembali ke Detail
    </a>
  </div>

  <div class="muted-note">
    <?= e((string) $booking['origin_code']) ?> &rarr; <?= e((string) $booking['destination_code']) ?>
    &middot; <?= e((string) $booking['airline']) ?> (<?= e((string) $booking['flight_code']) ?>)
  </div>

  <form method="post" action="<?= e(route_url('passenger')) ?>" class="field-group" style="gap:12px;" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save_passenger">

    <div class="field-group">
      <label class="field-label" for="full_name">Nama lengkap (minimal 3 huruf)</label>
      <input
        id="full_name"
        name="full_name"
        type="text"
        class="field-input"
        required
        minlength="3"
        placeholder="Contoh: Nara Putri"
        value="<?= e((string) ($old['full_name'] ?? '')) ?>"
      >
      <?php if (!empty($errors['full_name'])): ?>
        <div class="field-error"><?= e($errors['full_name']) ?></div>
      <?php endif; ?>
    </div>

    <div class="field-group">
      <label class="field-label" for="phone">Nomor ponsel (9&ndash;13 angka)</label>
      <input
        id="phone"
        name="phone"
        type="tel"
        inputmode="numeric"
        class="field-input"
        required
        placeholder="Contoh: 081234567890"
        value="<?= e((string) ($old['phone'] ?? '')) ?>"
      >
      <?php if (!empty($errors['phone'])): ?>
        <div class="field-error"><?= e($errors['phone']) ?></div>
      <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary btn-full">Lanjut ke Layanan Tambahan</button>
  </form>
</section>
