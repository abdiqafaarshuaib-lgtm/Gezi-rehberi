<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/helpers.php';
global $pdo;

$action = $_GET['action'] ?? '';
if ($action === 'logout') {
  logoutUser();
  redirect(url('home'));
}

$err = '';
$ok  = '';

if (is_post()) {
  $mode = $_POST['mode'] ?? 'login';

  if ($mode === 'register') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = (string)($_POST['pass'] ?? '');

    if ($name === '' || $email === '' || $pass === '') {
      $err = 'Tüm alanları doldurun.';
    } else {
      $check = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
      $check->execute([$email]);
      if ($check->fetch()) {
        $err = 'Bu e-posta zaten kayıtlı.';
      } else {
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash,role_id) VALUES (?,?,?,?)");
        $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), 3]);
        $ok = 'Kayıt başarılı. Şimdi giriş yapabilirsiniz.';
      }
    }
  }

  if ($mode === 'login') {
    $email = trim($_POST['email'] ?? '');
    $pass  = (string)($_POST['pass'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($pass, $user['password_hash'])) {
      $err = 'E-posta veya şifre hatalı.';
    } else {
      loginUser($user);
      redirect(url('home'));
    }
  }
}
?>

<div class="hero mb-4">
  <h1 class="h3 m-0">Hesabına Giriş Yap</h1>
  <small>İçerik eklemek için Admin/Editor yetkisi gerekir. Üyeler içerikleri görüntüler.</small>
</div>

<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert alert-success"><?= e($ok) ?></div><?php endif; ?>

<div class="row g-4">
  <div class="col-12 col-lg-6">
    <div class="card">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h2 class="h5 m-0">Giriş</h2>
          <span class="badge-soft">Login</span>
        </div>

        <form method="post">
          <input type="hidden" name="mode" value="login">

          <div class="mb-3">
            <label class="form-label">E-posta</label>
            <input class="form-control" name="email" type="email" required placeholder="ornek@mail.com">
          </div>

          <div class="mb-3">
            <label class="form-label">Şifre</label>
            <input class="form-control" name="pass" type="password" required placeholder="••••••••">
          </div>

          <button class="btn btn-primary w-100" type="submit">Giriş Yap</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-6">
    <div class="card">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h2 class="h5 m-0">Kayıt Ol</h2>
          <span class="badge-soft">Register</span>
        </div>

        <form method="post">
          <input type="hidden" name="mode" value="register">

          <div class="mb-3">
            <label class="form-label">Ad Soyad</label>
            <input class="form-control" name="name" required placeholder="Ad Soyad">
          </div>

          <div class="mb-3">
            <label class="form-label">E-posta</label>
            <input class="form-control" name="email" type="email" required placeholder="ornek@mail.com">
          </div>

          <div class="mb-3">
            <label class="form-label">Şifre</label>
            <input class="form-control" name="pass" type="password" required placeholder="••••••••">
          </div>

          <button class="btn btn-success w-100" type="submit">Kayıt Ol</button>
        </form>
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
