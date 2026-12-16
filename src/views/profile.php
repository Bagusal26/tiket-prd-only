<?php

declare(strict_types=1);

/** @var array<string, mixed>|null $booking */
/** @var array{full_name?:string,phone?:string} $prefill */
$displayName = $booking['passenger_name'] ?? ($prefill['full_name'] ?? 'Belum diisi');
$displayPhone = $booking['passenger_phone'] ?? ($prefill['phone'] ?? 'Belum diisi');
?>
<section class="card">
  <div class="row-between">
    <h1 style="margin:0;font-size:18px;">Profil Persona (Ilustrasi)</h1>
    <span class="badge">Persona Nara</span>
  </div>
  <div><strong>Nara</strong> &mdash; Mahasiswa 18&ndash;22 tahun</div>
  <div class="muted-note">
    Pemesan mandiri, sensitif terhadap perubahan harga total, dan memesan tiket
    pesawat melalui ponsel.
  </div>

  <form method="post" action="<?= e(route_url('profile')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="fill_nara">
    <button type="submit" class="btn btn-secondary">
      Gunakan Data Contoh Nara di Formulir Penumpang
    </button>
  </form>
</section>

<section class="card">
  <strong>Data Penumpang Sesi Aktif</strong>
  <div class="row-between">
    <span>Nama lengkap</span>
    <strong><?= e((string) $displayName) ?></strong>
  </div>
  <div class="row-between">
    <span>Nomor ponsel</span>
    <strong><?= e((string) $displayPhone) ?></strong>
  </div>
</section>

<section class="card-muted muted-note">
  Halaman ini hanya simulasi persona riset tanpa sistem akun maupun
  penyimpanan kredensial pengguna.
</section>
