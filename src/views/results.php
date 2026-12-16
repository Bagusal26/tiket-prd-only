<?php

declare(strict_types=1);

/** @var array<int, array{offset:int,iso:string,short:string,full:string,has_flights:bool}> $dateOptions */
/** @var int $selectedOffset */
/** @var string $sort */
/** @var array<int, array<string, mixed>> $flights */
$activeDate = $dateOptions[$selectedOffset];
$nearestDate = $dateOptions[14];
?>
<section class="card">
  <div class="row-between">
    <div>
      <h1 style="margin:0;font-size:18px;">SUB &rarr; DPS</h1>
      <div class="muted-note"><?= e($activeDate['full']) ?> &middot; 1 penumpang dewasa &middot; Ekonomi</div>
    </div>
    <a href="<?= e(route_url('search', ['offset' => $selectedOffset])) ?>">Ubah pencarian</a>
  </div>

  <div class="grid-3">
    <?php foreach ($dateOptions as $opt): ?>
      <a
        class="date-chip <?= $opt['offset'] === $selectedOffset ? 'is-selected' : '' ?>"
        href="<?= e(route_url('results', ['offset' => $opt['offset'], 'sort' => $sort])) ?>"
      >
        <span><?= e($opt['short']) ?></span>
        <span style="font-size:11px;opacity:0.85;">
          <?= $opt['has_flights'] ? 'Tersedia' : 'Tidak ada' ?>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php if (count($flights) === 0): ?>
  <section class="card-muted">
    <strong style="font-size:16px;">Tidak ada penerbangan pada tanggal ini.</strong>
    <div class="muted-note">
      Tidak tersedia jadwal Surabaya (SUB) &rarr; Denpasar (DPS) untuk tanggal
      <?= e($activeDate['full']) ?>.
    </div>
    <div>
      <a
        class="btn btn-primary"
        href="<?= e(route_url('results', ['offset' => 14, 'sort' => $sort])) ?>"
      >
        Pilih tanggal terdekat (<?= e($nearestDate['short']) ?>)
      </a>
    </div>
  </section>
<?php else: ?>
  <div class="grid-2">
    <a
      class="btn <?= $sort === 'cheapest' ? 'btn-primary' : 'btn-secondary' ?>"
      href="<?= e(route_url('results', ['offset' => $selectedOffset, 'sort' => 'cheapest'])) ?>"
    >
      Urutkan: Termurah
    </a>
    <a
      class="btn <?= $sort === 'earliest' ? 'btn-primary' : 'btn-secondary' ?>"
      href="<?= e(route_url('results', ['offset' => $selectedOffset, 'sort' => 'earliest'])) ?>"
    >
      Urutkan: Paling pagi
    </a>
  </div>

  <?php foreach ($flights as $flight): ?>
    <?php
      $dep = substr((string) $flight['departure_time'], 0, 5);
      $arr = substr((string) $flight['arrival_time'], 0, 5);
      $basePrice = (int) $flight['base_price'];
      $serviceFee = (int) $flight['service_fee'];
      $estTotal = $basePrice + $serviceFee;
    ?>
    <article class="card">
      <div class="row-between">
        <div>
          <div style="font-size:17px;font-weight:800;"><?= e($dep) ?> &rarr; <?= e($arr) ?></div>
          <div class="muted-note">
            <strong><?= e((string) $flight['airline']) ?></strong> (<?= e((string) $flight['flight_code']) ?>)
            &middot; <?= e((string) $flight['transit_count']) ?> transit
            &middot; <?= e(format_duration((int) $flight['duration_minutes'])) ?>
          </div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:16px;font-weight:800;"><?= e(format_rp($basePrice)) ?></div>
          <div class="muted-note">Harga tiket</div>
        </div>
      </div>

      <hr class="divider">

      <div class="row-between">
        <span class="muted-note">
          Estimasi total <strong><?= e(format_rp($estTotal)) ?></strong>
          (termasuk biaya layanan; belum termasuk layanan tambahan)
        </span>
        <a
          class="btn btn-primary"
          href="<?= e(route_url('detail', ['flight_id' => (int) $flight['id'], 'offset' => $selectedOffset])) ?>"
        >
          Lihat Detail
        </a>
      </div>
    </article>
  <?php endforeach; ?>
<?php endif; ?>
