<?php
session_start();
if (isset($_SESSION['usuario'])) { header('Location: ' . ($_SESSION['usuario'] === 'admin_atardecer' ? 'admin.php' : 'panel.php')); exit; }

$_SESSION['token'] ??= bin2hex(random_bytes(32));
$error = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        $error = 'La sesión expiró. Intenta de nuevo.';
    } elseif ($usuario === '' || $password === '') {
        $error = 'Escribe tu usuario y contraseña.';
    } else {
        require __DIR__ . '/conexion.php';
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE usuario = ?');
        $stmt->execute([$usuario]);
        $fila = $stmt->fetch();

        if ($fila && password_verify($password, $fila['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario'] = $fila['usuario'];
            header('Location: ' . ($_SESSION['usuario'] === 'admin_atardecer' ? 'admin.php' : 'panel.php'));
            exit;
        }
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | Reservas Paseo Áurea</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <main class="tarjeta">
        <div class="entrada" role="img" aria-label="Monumento de entrada de Paseo Áurea"></div>

        <form class="login" method="post" novalidate>
            <h1>Iniciar sesión</h1>
            <p class="subtitulo">Reserva el área común de Paseo Áurea.</p>

            <p class="error" id="error" role="alert"><?= htmlspecialchars($error) ?></p>
            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" autocomplete="username"
                   value="<?= htmlspecialchars($usuario) ?>">

            <label for="password">Contraseña</label>
            <div class="campo-password">
                <input type="password" id="password" name="password" autocomplete="current-password">
                <button type="button" id="ver" aria-pressed="false">Mostrar</button>
            </div>

            <button type="submit" class="entrar">Entrar</button>
        </form>
    </main>
    <script src="js/login.js"></script>
</body>
</html>
