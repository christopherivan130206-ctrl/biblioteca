<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: loginControlador.php");
    exit();
}

require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../config/BD.php';
require_once __DIR__ . '/../modelo/prestamo_abcModelo.php';
require_once __DIR__ . '/../vista/prestamo_abc.php';