<?php
require_once __DIR__ . '/../inc/header.php';
global $pdo;

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
  SELECT p.*, u.name AS author_name
  FROM posts p
  JOIN users u ON u.id = p.author_id
  WHERE p.id = ? AND p.status = 'published'
  LIMIT 1
");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
  http_response_code(404);
  exit('İçerik bulunamadı.');
}

// Benzer içerikler: aynı post hariç son 5 yayın
$stmt2 = $pdo->prepare("
  SELECT id, title
  FROM posts
  WHERE status='published' AND id <> ?
  ORDER BY created_at DESC
  LIMIT 5
");
$stmt2->execute([$id]);
$related = $stmt2->fetchAll();
?>

<div class="row g-4">
  <div class="col-12 col-lg-8">
    <article>
      <h1 class="h3"><?= e($post['title']) ?></h1>
      <p class="text-muted">Yazar: <?= e($post['author_name']) ?> • <?= e((string)$post['created_at']) ?></p>

      <?php if (!empty($post['image_path'])): ?>
        <img class="img-fluid rounded mb-3" src="uploads/<?= e($post['image_path']) ?>" alt="<?= e($post['title']) ?>">
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <?= nl2br(e($post['content'] ?? '')) ?>
        </div>
      </div>
    </article>
  </div>

  <div class="col-12 col-lg-4">
    <div class="card">
      <div class="card-body">
        <h2 class="h5">Benzer İçerikler</h2>
        <?php if (!$related): ?>
          <p class="text-muted mb-0">Başka içerik yok.</p>
        <?php else: ?>
          <ul class="list-group list-group-flush">
            <?php foreach($related as $r): ?>
              <li class="list-group-item">
                <a href="<?= e(url('post', ['id'=>$r['id']])) ?>"><?= e($r['title']) ?></a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div class="footer mt-5 py-4 text-center">
  <small>© <?= date('Y') ?> Gezi Rehberi</small>
</div>

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
