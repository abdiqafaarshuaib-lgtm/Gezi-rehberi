<?php
// inc/helpers.php
declare(strict_types=1);

function e(string $str): string {
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function redirect(string $to): void {
  header("Location: {$to}");
  exit;
}

function url(string $page, array $params = []): string {
  $q = http_build_query(array_merge(['page' => $page], $params));
  return 'index.php?' . $q;
}

function is_post(): bool {
  return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/* ===== CSRF ===== */
function csrf_token(): string {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function csrf_field(): string {
  $t = csrf_token();
  return '<input type="hidden" name="csrf_token" value="'.htmlspecialchars($t, ENT_QUOTES, 'UTF-8').'">';
}

function csrf_verify(): void {
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  $sent = $_POST['csrf_token'] ?? '';
  $sess = $_SESSION['csrf_token'] ?? '';
  if (!$sent || !$sess || !hash_equals($sess, $sent)) {
    http_response_code(419);
    exit('CSRF doğrulama hatası (419).');
  }
}
