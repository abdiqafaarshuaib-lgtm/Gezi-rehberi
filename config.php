<?php
// config.php
declare(strict_types=1);

$db_host = 'localhost';
$db_name = 'gezirehberi';
$db_user = 'root';
$db_pass = 'password'; // XAMPP/WAMP'e göre değiştir

$dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
  exit('DB bağlantı hatası: ' . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

define('BASE_URL', '/gezi-rehberi');      // proje klasör adı
define('UPLOAD_DIR', __DIR__ . '/uploads'); // fiziksel yol
