<?php
// Solo desde terminal: php crear_usuario.php casa12 miClave123
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
if ($argc !== 3) { exit("Uso: php crear_usuario.php usuario password\n"); }

require __DIR__ . '/conexion.php';
$stmt = $pdo->prepare('INSERT INTO usuarios (usuario, password_hash) VALUES (?, ?)');
$stmt->execute([$argv[1], password_hash($argv[2], PASSWORD_DEFAULT)]);
echo "Usuario creado\n";
