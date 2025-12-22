<?php
require 'config.php';

$name = "Admin";
$email = "admin@admin.com";
$passPlain = "123456"; // değiştir

$hash = password_hash($passPlain, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash,role_id) VALUES (?,?,?,1)");
$stmt->execute([$name, $email, $hash]);

echo "Admin oluşturuldu: $email / $passPlain";
