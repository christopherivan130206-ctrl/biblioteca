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
require_once __DIR__ . '/../modelo/prestamoModelo.php';

$id_usuario_sesion = (int)$_SESSION['id_usuario'];
$id_tipo_sesion    = isset($_SESSION['id_tipo']) ? (int)$_SESSION['id_tipo'] : 2;

$modelo = new prestamoModelo();
$datos_prestamos = $modelo->get_prestamos($id_usuario_sesion, $id_tipo_sesion);

require_once __DIR__ . '/../vista/buscador_prestamo.php'; // Ajusta el nombre si tu vista se llama distinto
?>