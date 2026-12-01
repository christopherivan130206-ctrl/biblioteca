<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../config/BD.php';
require_once __DIR__ . '/../modelo/menuModelo.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: loginControlador.php");
    exit();
}

$modelo = new menuModelo();
$usuario = $modelo->obtenerUsuarioPorId($_SESSION['id_usuario']);

$id_usuario = (int)$usuario['id_usuario'];
$nombre     = $usuario['nombres'];
$apellido   = $usuario['apellidos'];
$id_tipo    = (int)$usuario['id_tipo'];
$tipo       = $usuario['tipo'];


$_SESSION['id_tipo'] = $id_tipo;

require_once __DIR__ . '/../vista/menu.php';
?>