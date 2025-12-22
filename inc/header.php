<?php
// inc/header.php
require_once __DIR__ . '/../inc/helpers.php';
require_once __DIR__ . '/../inc/auth.php';

$u = currentUser();
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gezi Rehberi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>
<nav class="navbar navbar-expand-lg bg-light border-bottom">
  <div class="container">
    <a class="navbar-brand" href="<?= e(url('home')) ?>">Gezi Rehberi</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= e(url('home')) ?>">Ana Sayfa</a></li>
      </ul>

      <ul class="navbar-nav">
        <?php if ($u): ?>
          <li class="nav-item"><span class="nav-link">Merhaba, <?= e($u['name']) ?></span></li>
          <?php if (in_array($u['role_name'], ['Admin','Editor'], true)): ?>
            <li class="nav-item"><a class="nav-link" href="<?= e(url('admin')) ?>">Panel</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="<?= e(url('login', ['action'=>'logout'])) ?>">Çıkış</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= e(url('login')) ?>">Giriş</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
