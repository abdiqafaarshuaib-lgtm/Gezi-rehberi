<?php
require_once __DIR__ . '/../inc/header.php';
requireLogin();
requireRole(['Admin','Editor']);
global $pdo;

$u = currentUser();

// Silme işlemi (POST)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'delete_post') {
  csrf_verify();

  $postId = (int)($_POST['post_id'] ?? 0);

  // Postu çek
  $stmt = $pdo->prepare("SELECT id, author_id, image_path FROM posts WHERE id=? LIMIT 1");
  $stmt->execute([$postId]);
  $post = $stmt->fetch();

  if (!$post) exit('İçerik bulunamadı.');

  // Editor sadece kendi içeriğini silebilir
  if (!isAdmin() && (int)$post['author_id'] !== (int)$u['id']) {
    http_response_code(403);
    exit('Bu içeriği silemezsin.');
  }

  // DB'den sil
  $del = $pdo->prepare("DELETE FROM posts WHERE id=?");
  $del->execute([$postId]);

  // Dosyayı da sil (varsa)
  if (!empty($post['image_path'])) {
    $file = UPLOAD_DIR . '/' . $post['image_path'];
    if (is_file($file)) {
      @unlink($file);
    }
  }

  header('Location: index.php?page=admin_posts');
  exit;
}

// Listeleme
if (isAdmin()) {
  $stmt = $pdo->query("
    SELECT p.*, u.name AS author_name
    FROM posts p
    JOIN users u ON u.id=p.author_id
    ORDER BY p.created_at DESC
  ");
  $posts = $stmt->fetchAll();
} else {
  $stmt = $pdo->prepare("
    SELECT p.*, u.name AS author_name
    FROM posts p
    JOIN users u ON u.id=p.author_id
    WHERE p.author_id=?
    ORDER BY p.created_at DESC
  ");
  $stmt->execute([$u['id']]);
  $posts = $stmt->fetchAll();
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 m-0">İçerikler</h1>
  <a class="btn btn-primary" href="<?= e(url('admin_post_edit')) ?>">Yeni İçerik</a>
</div>

<table class="table table-bordered table-sm align-middle">
  <thead>
    <tr>
      <th>ID</th>
      <th>Başlık</th>
      <th>Yazar</th>
      <th>Durum</th>
      <th style="width:260px">İşlem</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($posts as $p): ?>
      <tr>
        <td><?= (int)$p['id'] ?></td>
        <td><?= e($p['title']) ?></td>
        <td><?= e($p['author_name']) ?></td>
        <td><?= e($p['status']) ?></td>
        <td class="d-flex gap-2">
          <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('admin_post_edit', ['id'=>$p['id']])) ?>">Düzenle</a>

          <form method="post" onsubmit="return confirm('Bu içeriği silmek istiyor musun?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete_post">
            <input type="hidden" name="post_id" value="<?= (int)$p['id'] ?>">
            <button class="btn btn-sm btn-outline-danger" type="submit">Sil</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<div class="footer mt-5 py-4 text-center">
  <small>© <?= date('Y') ?> Gezi Rehberi</small>
</div>

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
