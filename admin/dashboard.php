<?php
require_once __DIR__ . '/../inc/header.php';
requireLogin();
requireRole(['Admin','Editor']);
?>

<h1 class="h3 mb-3">Yönetim Paneli</h1>

<div class="list-group">
  <a class="list-group-item list-group-item-action" href="<?= e(url('admin_posts')) ?>">İçerikler</a>
  <?php if (isAdmin()): ?>
    <a class="list-group-item list-group-item-action" href="<?= e(url('admin_users')) ?>">Kullanıcılar</a>
  <?php endif; ?>
</div>
<div class="footer mt-5 py-4 text-center">
  <small>© <?= date('Y') ?> Gezi Rehberi</small>
</div>

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
