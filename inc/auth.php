<?php
// inc/auth.php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

function loginUser(array $user): void {
  session_regenerate_id(true);
  $_SESSION['user_id'] = (int)$user['id'];
}

function logoutUser(): void {
  $_SESSION = [];
  if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
      $params["path"], $params["domain"], $params["secure"], $params["httponly"]
    );
  }
  session_destroy();
}

function currentUser(): ?array {
  global $pdo;

  if (empty($_SESSION['user_id'])) return null;

  static $cached = null;
  if ($cached !== null) return $cached;

  $stmt = $pdo->prepare("
    SELECT u.id, u.name, u.email, u.role_id, r.name AS role_name
    FROM users u
    JOIN roles r ON r.id = u.role_id
    WHERE u.id = ?
    LIMIT 1
  ");
  $stmt->execute([$_SESSION['user_id']]);
  $cached = $stmt->fetch() ?: null;
  return $cached;
}

function requireLogin(): void {
  if (!currentUser()) {
    header('Location: index.php?page=login');
    exit;
  }
}

function requireRole(array $roles): void {
  $u = currentUser();
  if (!$u || !in_array($u['role_name'], $roles, true)) {
    http_response_code(403);
    exit('Erişim reddedildi (403).');
  }
}

function isAdmin(): bool {
  $u = currentUser();
  return $u && $u['role_name'] === 'Admin';
}

function isEditor(): bool {
  $u = currentUser();
  return $u && $u['role_name'] === 'Editor';
}
