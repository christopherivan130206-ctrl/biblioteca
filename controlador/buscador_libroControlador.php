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

$id_usuario_sesion = (int)$_SESSION['id_usuario'];
$id_tipo_sesion    = isset($_SESSION['id_tipo']) ? (int)$_SESSION['id_tipo'] : 2;
$parametro_busqueda = isset($_POST['txt_parametro']) ? trim($_POST['txt_parametro']) : '';

$conexion = Conectar::conexion();
$filtroSQL = "";

if ($parametro_busqueda !== '') {
    $seguro = $conexion->real_escape_string($parametro_busqueda);
    $filtroSQL = " WHERE l.titulo LIKE '%$seguro%'
                   OR l.isbn LIKE '%$seguro%'
                   OR c.nombre LIKE '%$seguro%'
                   OR CONCAT(a.nombres, ' ', a.apellidos) LIKE '%$seguro%' ";
}

$sqlLibros = "SELECT l.id_libro, l.isbn, l.titulo, l.anio, l.stock, l.descripcion,
                     c.nombre AS categoria,
                     CONCAT(a.nombres, ' ', a.apellidos) AS autor
              FROM libros l
              INNER JOIN categorias c ON l.id_categoria = c.id_categoria
              INNER JOIN autores a ON l.id_autor = a.id_autor
              $filtroSQL
              ORDER BY l.titulo ASC";

$resLibros = $conexion->query($sqlLibros);
$libros = [];

if ($resLibros) {
    while ($fila = $resLibros->fetch_assoc()) {
        $libros[] = $fila;
    }
}

require_once __DIR__ . '/../vista/buscador_libro.php';