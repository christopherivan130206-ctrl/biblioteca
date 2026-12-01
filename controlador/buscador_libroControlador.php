<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: loginControlador.php");
    exit();
}

require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../modelo/libroModelo.php';

$esAdmin = isset($_SESSION['id_tipo']) && (int)$_SESSION['id_tipo'] === 1;

$libro = new libroModelo();
$data = ["libros" => []];

if (isset($_POST['btn_buscar']) && !empty(trim($_POST['txt_parametro'] ?? ''))) {
    $parametro = trim($_POST['txt_parametro']);
    if (method_exists($libro, 'buscar_libros')) {
        $data["libros"] = $libro->buscar_libros($parametro);
    } else {
        $data["libros"] = $libro->get_libros();
    }
} else {
    $data["libros"] = $libro->get_libros();
}

require_once __DIR__ . '/../vista/buscador_libro.php';
?>