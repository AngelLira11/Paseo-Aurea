<?php
session_start();
date_default_timezone_set('America/Monterrey');
header('Content-Type: application/json');

function responder($datos, $codigo = 200) { http_response_code($codigo); echo json_encode($datos); exit; }

if (!isset($_SESSION['usuario'])) responder(['error' => 'Inicia sesión de nuevo.'], 401);
require __DIR__ . '/conexion.php';
$comunes = require __DIR__ . '/comunes.php';
$yo = $_SESSION['usuario'];
$hoy = date('Y-m-d');
$q = $pdo->prepare('SELECT casa FROM usuarios WHERE usuario = ?');
$q->execute([$yo]);
$miCasa = (string)($q->fetchColumn() ?: '');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $q = $pdo->prepare('SELECT id, fecha, casa, tipo, usuario, CASE WHEN tipo = \'comun\' THEN nombre END AS nombre FROM reservaciones WHERE fecha >= ? ORDER BY fecha');
    $q->execute([substr($hoy, 0, 7) . '-01']);
    $lista = array_map(function ($r) use ($yo) {
        $r['mia'] = $r['usuario'] === $yo;
        unset($r['usuario']);
        return $r;
    }, $q->fetchAll());
    responder(['comunes' => $comunes, 'micasa' => $miCasa, 'hoy' => $hoy, 'reservaciones' => $lista]);
}

if (!hash_equals($_SESSION['token'] ?? '', $_SERVER['HTTP_X_TOKEN'] ?? '')) responder(['error' => 'Recarga la página.'], 403);
$d = json_decode(file_get_contents('php://input'), true) ?? [];

if (($d['accion'] ?? '') === 'cancelar') {
    $q = $pdo->prepare('DELETE FROM reservaciones WHERE id = ? AND usuario = ? AND fecha >= ? AND tipo <> \'comun\'');
    $q->execute([(int)($d['id'] ?? 0), $yo, $hoy]);
    responder(['ok' => true]);
}

$fecha = (string)($d['fecha'] ?? '');
$nombre = trim((string)($d['nombre'] ?? ''));
$casa = $miCasa ?: trim((string)($d['casa'] ?? ''));
$f = DateTime::createFromFormat('Y-m-d', $fecha);

if (!$f || $f->format('Y-m-d') !== $fecha || $fecha < $hoy) responder(['error' => 'Esa fecha no está disponible.'], 422);
if (isset($comunes[substr($fecha, 5)])) responder(['error' => 'No se puede apartar este día por ser día de uso común.'], 422);
if ($nombre === '' || $casa === '' || strlen($nombre) > 80 || strlen($casa) > 10) responder(['error' => 'Revisa tu nombre y número de casa.'], 422);

$q = $pdo->prepare('SELECT autorizada FROM residencias WHERE casa = ?');
$q->execute([ctype_digit($casa) ? (int)$casa : 0]);
$autorizada = $q->fetchColumn();
if ($autorizada === false) responder(['error' => 'Ese número de casa no existe.'], 422);
if (!(int)$autorizada) responder(['error' => 'Esa casa está bloqueada. Contacta al administrador.'], 403);

try {
    $q = $pdo->prepare('INSERT INTO reservaciones (fecha, nombre, casa, usuario) VALUES (?, ?, ?, ?)');
    $q->execute([$fecha, $nombre, $casa, $yo]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') responder(['error' => 'Alguien acaba de apartar ese día.'], 409);
    throw $e;
}
responder(['ok' => true]);
