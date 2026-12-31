<?php
// Cambia estos datos por los de tu servidor (estos son los de XAMPP por defecto)
$pdo = new PDO('mysql:host=localhost;dbname=reservas;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
