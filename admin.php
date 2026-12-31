<?php
session_start();
if (($_SESSION['usuario'] ?? '') !== 'admin_atardecer') { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administración | Paseo Áurea</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/panel.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body data-token="<?= htmlspecialchars($_SESSION['token']) ?>">
<header class="franja">
    <div class="marca"><span class="logo">◎</span><div><b>PASEO ÁUREA - ATARDECER 1</b><small>Reserva de Zona de grill</small></div></div>
    <nav>
        <a href="panel.php#calendario">Calendario</a>
        <a href="panel.php#reservaciones">Reservaciones</a>
        <a href="panel.php#reglamento">Reglamento</a>
        <a href="admin.php">Admin</a>
        <a href="panel.php#calendario" class="boton">Reservar</a>
    </nav>
</header>
<div class="admin">
    <div class="titular"><h1>Administración</h1><div><button id="actualizar">Actualizar</button> <a href="logout.php">Cerrar sesión</a></div></div>
    <div class="pestanas">
        <button data-vista="residencias" class="activa">Residencias</button>
        <button data-vista="reservaciones">Reservaciones (<span id="total">0</span>)</button>
    </div>
    <div class="filtros" id="filtros">
        <input id="buscar" placeholder="Buscar por casa o propietario" aria-label="Buscar por casa o propietario">
        <button data-filtro="todas" class="activa">Todas (<span></span>)</button>
        <button data-filtro="si">Autorizadas (<span></span>)</button>
        <button data-filtro="no">Bloqueadas (<span></span>)</button>
    </div>
    <p><button id="nuevo" class="boton">+ Dar de alta vecino</button> <span id="aviso" role="status"></span></p>
    <div class="tarjeta" id="filas"></div>
</div>
<dialog id="editor">
    <form method="dialog">
        <h3 id="casaEditada"></h3>
        <label>Propietario <input name="propietario" maxlength="80"></label>
        <label>Teléfono <input name="telefono" maxlength="20"></label>
        <button class="boton" value="guardar">Guardar</button> <button value="no">Cancelar</button>
    </form>
</dialog>
<dialog id="alta">
    <form id="formAlta">
        <h3>Dar de alta vecino</h3>
        <label>Número de casa <input name="casa" type="number" min="1" max="9999" required></label>
        <label>Nombre completo <input name="nombre" maxlength="80" required></label>
        <label>Número de teléfono <input name="telefono" type="tel" maxlength="20" required></label>
        <label>Usuario <input name="usuario" maxlength="50" autocomplete="off" required></label>
        <label>Contraseña (mínimo 8) <input name="password" type="password" minlength="8" autocomplete="new-password" required></label>
        <p id="errorAlta" role="alert"></p>
        <button class="boton">Dar de alta</button> <button type="button" id="cerrarAlta">Cancelar</button>
    </form>
</dialog>
<script src="js/admin.js"></script>
</body>
</html>
