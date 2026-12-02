<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: loginControlador.php");
    exit();
}

if (!isset($_SESSION['id_tipo']) || (int)$_SESSION['id_tipo'] !== 1) {
    header("Location: menuControlador.php?error=acceso_denegado");
    exit();
}

require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../config/BD.php';
require_once __DIR__ . '/../modelo/prestamo_modificarModelo.php';
require_once __DIR__ . '/../vista/prestamo_modificar.php';
?>