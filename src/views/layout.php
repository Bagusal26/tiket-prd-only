<?php

declare(strict_types=1);

/** @var string $pageTitle */
/** @var string $viewFile */
/** @var array<string, mixed> $viewData */
$currentRoute = (string) ($viewData['route'] ?? 'home');
$flashError = $viewData['flashError'] ?? null;
$flashSuccess = $viewData['flashSuccess'] ?? null;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — Tiket Pesawat (Ilustrasi)</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="app-header">
    <div class="app-header-inner">
      <div>
        <a class="brand-title" href="<?= e(route_url('home')) ?>">Tiket Pesawat</a>
        <div class="brand-subtitle">Simulasi Pemesanan &middot; Data Ilustrasi</div>
      </div>
      <nav class="top-nav" aria-label="Menu utama">
        <a href="<?= e(route_url('home')) ?>" class="<?= $currentRoute === 'home' ? 'is-active' : '' ?>">Beranda</a>
        <a href="<?= e(route_url('orders')) ?>" class="<?= $currentRoute === 'orders' ? 'is-active' : '' ?>">Pesanan Saya</a>
        <a href="<?= e(route_url('help', ['from' => $currentRoute])) ?>" class="<?= $currentRoute === 'help' ? 'is-active' : '' ?>">Bantuan</a>
        <a href="<?= e(route_url('profile')) ?>" class="<?= $currentRoute === 'profile' ? 'is-active' : '' ?>">Profil</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if (!empty($flashError)): ?>
      <div class="alert-error" role="alert"><?= e((string) $flashError) ?></div>
    <?php endif; ?>

    <?php if (!empty($flashSuccess)): ?>
      <div class="alert-success" role="status"><?= e((string) $flashSuccess) ?></div>
    <?php endif; ?>

    <?php
    extract($viewData, EXTR_SKIP);
    require $viewFile;
    ?>
  </main>
</body>
</html>
