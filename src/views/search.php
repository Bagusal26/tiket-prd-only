<?php

declare(strict_types=1);

/** @var array<int, array{offset:int,iso:string,short:string,full:string,has_flights:bool}> $dateOptions */
/** @var int $selectedOffset */
?>
<section class="card">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;">Cari Penerbangan</h1>
    <a href="<?= e(route_url('home')) ?>">Kembali ke Beranda</a>
  </div>

  <form method="get" action="index.php" class="field-group" style="gap:12px;">
    <input type="hidden" name="route" value="results">

    <div class="grid-2">
      <div class="field-group">
        <span class="field-label">Asal</span>
        <div class="field-input" style="background:var(--surface-muted);">Surabaya (SUB)</div>
      </div>
      <div class="field-group">
        <span class="field-label">Tujuan</span>
        <div class="field-input" style="background:var(--surface-muted);">Denpasar (DPS)</div>
      </div>
    </div>

    <div class="field-group">
      <span class="field-label">Pilih tanggal berangkat</span>
      <div class="grid-3">
        <?php foreach ($dateOptions as $opt): ?>
          <label class="radio-card" style="justify-content:center;text-align:center;">
            <input
              type="radio"
              name="offset"
              value="<?= e($opt['offset']) ?>"
              <?= $opt['offset'] === $selectedOffset ? 'checked' : '' ?>
            >
            <div>
              <div style="font-weight:700;font-size:13px;"><?= e($opt['short']) ?></div>
              <div class="muted-note">
                <?= $opt['has_flights'] ? '+' . e($opt['offset']) . ' hari' : 'Jadwal kosong' ?>
              </div>
            </div>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="field-group">
      <span class="field-label">Penumpang &amp; Kelas</span>
      <div class="field-input" style="background:var(--surface-muted);">1 penumpang dewasa &middot; Ekonomi</div>
    </div>

    <div class="card-muted muted-note">
      Estimasi total pada hasil pencarian sudah mencakup biaya layanan Rp47.993
      sejak awal.
    </div>

    <button type="submit" class="btn btn-primary btn-full">Cari Penerbangan</button>
  </form>
</section>
