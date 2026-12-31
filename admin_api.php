<?php
session_start();
date_default_timezone_set('America/Monterrey');
header('Content-Type: application/json');

function responder($d, $c = 200) { http_response_code($c); echo json_encode($d); exit; }

if (($_SESSION['usuario'] ?? '') !== 'admin_atardecer') responder(['error' => 'Sin permiso.'], 403);
require __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $q = $pdo->prepare('SELECT id, fecha, nombre, casa, tipo FROM reservaciones WHERE fecha >= ? AND tipo <> \'comun\' ORDER BY fecha');
    $q->execute([date('Y-m-d')]);
    responder([
        'residencias' => $pdo->query('SELECT * FROM residencias ORDER BY casa')->fetchAll(),
        'reservaciones' => $q->fetchAll(),
    ]);
}

if (!hash_equals($_SESSION['token'] ?? '', $_SERVER['HTTP_X_TOKEN'] ?? '')) responder(['error' => 'Recarga la página.'], 403);
$d = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($d['accion'] ?? '') {
    case 'estado':
        $pdo->prepare('UPDATE residencias SET autorizada = ? WHERE casa = ?')
            ->execute([empty($d['autorizada']) ? 0 : 1, (int)$d['casa']]);
        break;
    case 'editar':
        $pdo->prepare('UPDATE residencias SET propietario = ?, telefono = ? WHERE casa = ?')
            ->execute([trim((string)$d['propietario']), trim((string)$d['telefono']), (int)$d['casa']]);
        break;
    case 'alta':
        $casa = (int)($d['casa'] ?? 0);
        $nombre = trim((string)($d['nombre'] ?? ''));
        $usuario = trim((string)($d['usuario'] ?? ''));
        $password = (string)($d['password'] ?? '');
        $telefono = trim((string)($d['telefono'] ?? ''));
        if (!preg_match('/^[0-9+ ()-]{7,20}$/', $telefono)) responder(['error' => 'Escribe un número de teléfono válido.'], 422);
        if ($casa < 1 || $casa > 9999 || $nombre === '' || $usuario === '' || strlen($usuario) > 50) responder(['error' => 'Completa todos los campos.'], 422);
        if (strlen($password) < 8) responder(['error' => 'La contraseña debe tener al menos 8 caracteres.'], 422);
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO usuarios (usuario, password_hash, nombre, casa) VALUES (?, ?, ?, ?)')
                ->execute([$usuario, password_hash($password, PASSWORD_DEFAULT), $nombre, $casa]);
            $q = $pdo->prepare('SELECT 1 FROM residencias WHERE casa = ?');
            $q->execute([$casa]);
            $sql = $q->fetchColumn()
                ? 'UPDATE residencias SET propietario = ?, telefono = ? WHERE casa = ?'
                : 'INSERT INTO residencias (propietario, telefono, casa) VALUES (?, ?, ?)';
            $pdo->prepare($sql)->execute([$nombre, $telefono, $casa]);
            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            if ($e->getCode() === '23000') responder(['error' => 'Ese usuario ya existe o la casa ya tiene una cuenta.'], 409);
            throw $e;
        }
        break;
    case 'cancelar':
        $pdo->prepare('DELETE FROM reservaciones WHERE id = ? AND tipo <> \'comun\'')->execute([(int)$d['id']]);
        break;
    default:
        responder(['error' => 'Acción no válida.'], 400);
}
responder(['ok' => true]);
