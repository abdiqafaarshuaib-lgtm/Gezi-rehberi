<?php
require_once __DIR__ . '/../inc/header.php';
requireLogin();
requireRole(['Admin']);
global $pdo;

// Rol güncelleme
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['action'] ?? '') === 'update_role') {
  csrf_verify();

  $userId = (int)($_POST['user_id'] ?? 0);
  $roleId = (int)($_POST['role_id'] ?? 0);

  // Admin kendini yanlışlıkla düşürmesin
  $me = currentUser();
  if ($me && $userId === (int)$me['id'] && $roleId !== 1) {
    exit('Kendi rolünü Admin dışına alamazsın.');
  }

  if (!in_array($roleId, [1,2,3], true)) {
    exit('Geçersiz rol.');
  }

  $stmt = $pdo->prepare("UPDATE users SET role_id=? WHERE id=?");
  $stmt->execute([$roleId, $userId]);

  header('Location: index.php?page=admin_users');
  exit;
}

// Roller
$roles = $pdo->query("SELECT id, name FROM roles ORDER BY id")->fetchAll();

// Kullanıcılar
$users = $pdo->query("
  SELECT u.id, u.name, u.email, u.role_id, r.name AS role_name
  FROM users u
  JOIN roles r ON r.id=u.role_id
  ORDER BY u.id DESC
")->fetchAll();
?>

<h1 class="h4 mb-3">Kullanıcılar</h1>

<table class="table table-bordered table-sm align-middle">
  <thead>
    <tr>
      <th>ID</th>
      <th>Ad</th>
      <th>E-posta</th>
      <th>Rol</th>
      <th style="width:260px">Rol Değiştir</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($users as $x): ?>
      <tr>
        <td><?= (int)$x['id'] ?></td>
        <td><?= e($x['name']) ?></td>
        <td><?= e($x['email']) ?></td>
        <td><?= e($x['role_name']) ?></td>
        <td>
          <form method="post" class="d-flex gap-2">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_role">
            <input type="hidden" name="user_id" value="<?= (int)$x['id'] ?>">

            <select class="form-select form-select-sm" name="role_id">
              <?php foreach($roles as $r): ?>
                <option value="<?= (int)$r['id'] ?>" <?= ((int)$x['role_id'] === (int)$r['id']) ? 'selected' : '' ?>>
                  <?= e($r['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>

            <button class="btn btn-sm btn-primary" type="submit">Kaydet</button>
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
