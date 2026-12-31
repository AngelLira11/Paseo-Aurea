<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zona de grill | Paseo Áurea</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/panel.css">
</head>
<body data-token="<?= htmlspecialchars($_SESSION['token'] ?? '') ?>">
<header>
    <div class="marca"><span class="logo">◎</span><div><b>PASEO ÁUREA - ATARDECER 1</b><small>Reserva de Zona de grill</small></div></div>
    <nav>
        <a href="#calendario">Calendario</a>
        <a href="#reservaciones">Reservaciones</a>
        <a href="#reglamento">Reglamento</a>
        <?php if ($_SESSION['usuario'] === 'admin_atardecer'): ?><a href="admin.php">Admin</a><?php endif; ?>
        <a href="logout.php">Salir</a>
        <a href="#calendario" class="boton primero">Reservar</a>
    </nav>
</header>

<section class="portada">
    <div class="texto">
        <span class="pastilla">Área común exclusiva para residentes</span>
        <h1>Reserva la zona de grill para tu próxima reunión</h1>
        <p>Elige un día libre y apártalo completo con tu nombre y número de casa.</p>
        <button class="blanco primero">Primera fecha libre</button>
        <a class="cristal" href="#calendario">Ver disponibilidad</a>
    </div>
    <div class="datos">
        <div><b id="activas">–</b>Reservaciones activas</div>
        <div><b id="libres">–</b>Días libres este mes</div>
        <div><b>1</b>Reservación por día</div>
    </div>
</section>

<main id="calendario">
    <div class="tarjeta">
        <div class="mes"><h2 id="titulo"></h2><div><button id="antes" aria-label="Mes anterior">‹</button> <button id="despues" aria-label="Mes siguiente">›</button></div></div>
        <div class="rejilla semana"><span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span><span>Dom</span></div>
        <div class="rejilla" id="dias"></div>
        <p class="leyenda"><i></i>Libre <i class="reserva"></i>Reservado <i class="comun"></i>Uso común <i class="no"></i>No disponible</p>
    </div>

    <aside class="tarjeta">
        <h3 id="seleccion">Selecciona un día</h3>
        <p id="ayuda">Toca una fecha libre del calendario para llenar tu reservación.</p>
        <form id="formulario" hidden>
            <label>Nombre <input name="nombre" maxlength="80" required></label>
            <label>Número de casa <input name="casa" maxlength="10" required></label>
            <button class="boton">Confirmar reservación</button>
        </form>
        <p id="mensaje" role="status"></p>
    </aside>
</main>

<section class="seccion" id="reservaciones"><h2>Reservaciones</h2><ul id="lista"></ul></section>

<section class="reglamento" id="reglamento"><div class="ancho"><h2>Lo más importante del reglamento</h2>
<div class="cifras">
    <article><b>3 días</b><p>de anticipación, como mínimo. Tiene preferencia quien reserve primero.</p></article>
    <article><b>$500</b><p>MXN de depósito obligatorio. Se reembolsa cuando el Comité verifica que quedó limpio.</p></article>
    <article><b>50</b><p>personas como máximo. Las reuniones más grandes están prohibidas.</p></article>
    <article><b>10 pm</b><p>de domingo a jueves, 11 pm los viernes y 12 am los sábados: límite de ruido.</p></article>
</div>
<div class="grupos">
    <article><span aria-hidden="true">📋</span><h3>Antes de reservar</h3><ul><li>El grill es exclusivo para colonos.</li><li>Con cuotas de mantenimiento atrasadas se pierde el derecho a reservar, usar o ingresar al área.</li><li>No se permite usarlo para ventas, bazares ni fines comerciales.</li></ul></article>
    <article><span aria-hidden="true">🍖</span><h3>Durante el evento</h3><ul><li>No se permite el ingreso de mascotas, en ninguna circunstancia.</li><li>Las bocinas se permiten a volumen moderado y dentro del horario de ruido.</li><li>Después se puede seguir conviviendo con música moderada y sin molestar a los vecinos.</li></ul></article>
    <article><span aria-hidden="true">✨</span><h3>Al terminar</h3><ul><li>Entrega el área impecable a más tardar el día siguiente por la mañana: brasas apagadas, parrilla y mesas limpias, y basura en bolsas amarradas.</li><li>No uses ácidos, abrasivos ni solventes fuertes.</li><li>No te lleves sillas, mesas ni accesorios.</li><li>Los daños se cobran por separado del depósito.</li></ul></article>
</div></div></section>

<section class="comunes"><div class="ancho"><h2>Días de uso común</h2>
<p>Cada año, en estas fechas nadie puede apartar el grill: se comparte entre todos los vecinos o el Comité organiza un evento.</p>
<div class="fechas">
    <article><header>Abril</header><b>30</b><span>Día del Niño</span></article>
    <article><header>Mayo</header><b>10</b><span>Día de la Madre</span></article>
    <article><header>Junio</header><b>20</b><span>Día del Padre</span></article>
    <article><header>Octubre</header><b>31</b><span>Halloween</span></article>
    <article><header>Diciembre</header><b>11</b><span>Posada Vecinal</span></article>
</div></div></section>

<script src="js/panel.js"></script>
</body>
</html>
