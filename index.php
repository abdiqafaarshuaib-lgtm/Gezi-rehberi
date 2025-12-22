<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/auth.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {
  case 'home':
    require __DIR__ . '/templates/home.php';
    break;

  case 'post':
    require __DIR__ . '/templates/post_view.php';
    break;

  case 'login':
    require __DIR__ . '/templates/login.php';
    break;

  // admin sayfaları index.php içinden çağrılıyor
  case 'admin':
    require __DIR__ . '/admin/dashboard.php';
    break;

  case 'admin_posts':
    require __DIR__ . '/admin/posts.php';
    break;

  case 'admin_post_edit':
    require __DIR__ . '/admin/post_edit.php';
    break;

  case 'admin_users':
    require __DIR__ . '/admin/users.php';
    break;

  default:
    http_response_code(404);
    echo "Sayfa bulunamadı.";
}
