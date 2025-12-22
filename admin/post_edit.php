<?php
require_once __DIR__ . '/../inc/header.php';
requireLogin();
requireRole(['Admin','Editor']);
global $pdo;

$u = currentUser();
$id = (int)($_GET['id'] ?? 0);

$post = [
  'title' => '', 'excerpt' => '', 'content' => '', 'status' => 'draft', 'image_path' => '', 'author_id' => $u['id']
];

if ($id) {
  $stmt = $pdo->prepare("SELECT * FROM posts WHERE id=? LIMIT 1");
  $stmt->execute([$id]);
  $row = $stmt->fetch();
  if (!$row) exit('İçerik bulunamadı.');

  if (!isAdmin() && (int)$row['author_id'] !== (int)$u['id']) {
    http_response_code(403);
    exit('Bu içeriği düzenleyemezsiniz.');
  }
  $post = $row;
}

$err = '';

function make_slug(string $title): string {
  $s = trim($title);
  $s = mb_strtolower($s, 'UTF-8');
  $map = ['ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'];
  $s = strtr($s, $map);
  $s = preg_replace('/[^a-z0-9]+/u', '-', $s);
  $s = trim($s, '-');
  return $s ?: 'post';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
  csrf_verify();

  $title   = trim($_POST['title'] ?? '');
  $excerpt = trim($_POST['excerpt'] ?? '');
  $content = trim($_POST['content'] ?? '');
  $status  = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';

  if ($title === '') $err = 'Başlık zorunlu.';

  $imageName = $post['image_path'] ?? '';
  $oldImage  = $post['image_path'] ?? '';

  if (!$err && !empty($_FILES['image']) && ($_FILES['image']['error'] ?? 0) === UPLOAD_ERR_OK) {
    $tmp = $_FILES['image']['tmp_name'];
    $orig = basename($_FILES['image']['name']);
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];

    if (!in_array($ext, $allowed, true)) {
      $err = 'Sadece jpg/jpeg/png/webp yükleyin.';
    } elseif (($_FILES['image']['size'] ?? 0) > 3*1024*1024) {
      $err = 'Dosya en fazla 3MB olmalı.';
    } else {
      $imageName = uniqid('img_', true) . '.' . $ext;
      $dest = UPLOAD_DIR . '/' . $imageName;
      if (!move_uploaded_file($tmp, $dest)) {
        $err = 'Resim yüklenemedi.';
      } else {
        if (!empty($oldImage)) {
          $oldPath = UPLOAD_DIR . '/' . $oldImage;
          if (is_file($oldPath)) @unlink($oldPath);
        }
      }
    }
  }

  if (!$err) {
    if ($id) {
      $stmt = $pdo->prepare("
        UPDATE posts
        SET title=?, excerpt=?, content=?, status=?, image_path=?, updated_at=NOW()
        WHERE id=?
      ");
      $stmt->execute([$title, $excerpt, $content, $status, $imageName, $id]);
    } else {
      $slug = make_slug($title) . '-' . time();

      $stmt = $pdo->prepare("
        INSERT INTO posts (title, slug, excerpt, content, author_id, status, image_path)
        VALUES (?,?,?,?,?,?,?)
      ");
      $stmt->execute([$title, $slug, $excerpt, $content, $u['id'], $status, $imageName]);
    }

    header('Location: index.php?page=admin_posts');
    exit;
  }
}
?>

<h1 class="h4 mb-3"><?= $id ? 'İçerik Düzenle' : 'Yeni İçerik' ?></h1>

<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="card card-body">
  <?= csrf_field() ?>

  <div class="mb-2">
    <label class="form-label">Başlık</label>
    <input class="form-control" name="title" value="<?= e($post['title'] ?? '') ?>" required>
  </div>

  <div class="mb-2">
    <label class="form-label">Kısa Açıklama</label>
    <textarea class="form-control" name="excerpt" rows="2"><?= e($post['excerpt'] ?? '') ?></textarea>
  </div>

  <div class="mb-2">
    <label class="form-label">İçerik</label>
    <textarea class="form-control" name="content" rows="8"><?= e($post['content'] ?? '') ?></textarea>
  </div>

  <div class="mb-2">
    <label class="form-label">Durum</label>
    <select class="form-select" name="status">
      <option value="draft" <?= ($post['status'] ?? '')==='draft'?'selected':'' ?>>Taslak</option>
      <option value="published" <?= ($post['status'] ?? '')==='published'?'selected':'' ?>>Yayınla</option>
    </select>
  </div>

  <div class="mb-2">
    <label class="form-label">Kapak Görseli</label>
    <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
    <?php if (!empty($post['image_path'])): ?>
      <div class="mt-2">
        <img src="uploads/<?= e($post['image_path']) ?>" style="max-width:220px" class="img-thumbnail" alt="">
      </div>
    <?php endif; ?>
  </div>

  <button class="btn btn-primary" type="submit">Kaydet</button>
</form>
<div class="footer mt-5 py-4 text-center">
  <small>© <?= date('Y') ?> Gezi Rehberi</small>
</div>

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
