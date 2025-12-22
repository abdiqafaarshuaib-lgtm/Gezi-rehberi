<?php
require_once __DIR__ . '/../inc/header.php';
global $pdo;

$perPage = 12;
$pageNum = (int)($_GET['p'] ?? 1);
if ($pageNum < 1) $pageNum = 1;

$q = trim($_GET['q'] ?? '');
$offset = ($pageNum - 1) * $perPage;

// WHERE koşulu
$where = "WHERE status='published'";
$params = [];

if ($q !== '') {
  $where .= " AND title LIKE ?";
  $params[] = '%' . $q . '%';
}

// Toplam sayım
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM posts $where");
$stmtCount->execute($params);
$total = (int)$stmtCount->fetchColumn();

$totalPages = (int)ceil($total / $perPage);
if ($totalPages < 1) $totalPages = 1;
if ($pageNum > $totalPages) $pageNum = $totalPages;

$offset = ($pageNum - 1) * $perPage;

// İçerikleri çek
$sql = "
  SELECT id, title, excerpt, image_path, created_at
  FROM posts
  $where
  ORDER BY created_at DESC
  LIMIT ? OFFSET ?
";
$stmt = $pdo->prepare($sql);

// dinamik parametreler (q varsa 1. param)
$idx = 1;
foreach ($params as $p) {
  $stmt->bindValue($idx++, $p, PDO::PARAM_STR);
}
$stmt->bindValue($idx++, $perPage, PDO::PARAM_INT);
$stmt->bindValue($idx++, $offset, PDO::PARAM_INT);

$stmt->execute();
$posts = $stmt->fetchAll();
?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
  <div class="hero mb-4">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
    <div>
      <h1 class="h3 m-0">Gezi Rehberi</h1>
      <small>Şehirler, rotalar ve öneriler — en güncel paylaşımlar burada.</small>
    </div>
    <div class="badge-soft bg-white text-dark">
      <?= (int)$total ?> içerik
    </div>
  </div>
</div>

  <h1 class="h3 m-0">Son Paylaşımlar</h1>

  <form class="d-flex gap-2" method="get" action="index.php">
    <input type="hidden" name="page" value="home">
    <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Başlıkta ara...">
    <button class="btn btn-outline-primary">Ara</button>
    <?php if ($q !== ''): ?>
      <a class="btn btn-outline-secondary" href="<?= e(url('home')) ?>">Temizle</a>
    <?php endif; ?>
  </form>
</div>

<?php if (!$posts): ?>
  <div class="alert alert-warning">
    Sonuç bulunamadı. <?= $q !== '' ? 'Arama: "'.e($q).'"' : '' ?>
  </div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach ($posts as $p): ?>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100">
          <?php if (!empty($p['image_path'])): ?>
            <img class="card-img-top" src="uploads/<?= e($p['image_path']) ?>" alt="<?= e($p['title']) ?>">
          <?php endif; ?>
          <div class="text-muted small mb-2"><?= e((string)$p['created_at']) ?></div>
          <div class="card-body">
            <h5 class="card-title"><?= e($p['title']) ?></h5>
            <p class="card-text"><?= e($p['excerpt'] ?? '') ?></p>
            <a class="btn btn-primary" href="<?= e(url('post', ['id' => $p['id']])) ?>">Oku</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($totalPages > 1): ?>
    <nav class="mt-4">
      <ul class="pagination">
        <?php
          $baseParams = ['p' => max(1, $pageNum - 1)];
          if ($q !== '') $baseParams['q'] = $q;
        ?>
        <li class="page-item <?= ($pageNum <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= e(url('home', ['p'=>$pageNum-1] + ($q!==''?['q'=>$q]:[]))) ?>">Önceki</a>
        </li>

        <?php
          $start = max(1, $pageNum - 3);
          $end   = min($totalPages, $pageNum + 3);
          for ($i=$start; $i<=$end; $i++):
            $paramsLink = ['p'=>$i];
            if ($q !== '') $paramsLink['q'] = $q;
        ?>
          <li class="page-item <?= ($i === $pageNum) ? 'active' : '' ?>">
            <a class="page-link" href="<?= e(url('home', $paramsLink)) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>

        <li class="page-item <?= ($pageNum >= $totalPages) ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= e(url('home', ['p'=>$pageNum+1] + ($q!==''?['q'=>$q]:[]))) ?>">Sonraki</a>
        </li>
      </ul>
    </nav>
  <?php endif; ?>
<?php endif; ?>
<div class="footer mt-5 py-4 text-center">
  <small>© <?= date('Y') ?> Gezi Rehberi</small>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
