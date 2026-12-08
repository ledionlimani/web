<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'KTM Moto Service';
?>
<!doctype html>
<html lang="sq">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | KTM Moto Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= $assetPrefix ?? '' ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $assetPrefix ?? '' ?>index.php"><span class="brand-mark">K</span> KTM <span class="brand-light">MOTO SERVICE</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?? '' ?>index.php">Ballina</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?? '' ?>about.php">Rreth nesh</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?? '' ?>services.php">Shërbimet</a></li>
        <?php if (isLoggedIn()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= $assetPrefix ?? '' ?><?= isAdmin() ? 'admin/dashboard.php' : 'client/dashboard.php' ?>">Paneli im</a></li>
          <li class="nav-item"><a class="btn btn-outline-orange btn-sm ms-lg-2" href="<?= $assetPrefix ?? '' ?>logout.php">Dil</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-orange btn-sm ms-lg-2" href="<?= $assetPrefix ?? '' ?>login.php">Kyçu <i class="bi bi-arrow-right"></i></a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main>
