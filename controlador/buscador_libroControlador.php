<?php
    require_once __DIR__ . '/../config/connect_db.php';
    require_once __DIR__ . '/../modelo/libroModelo.php';
    $libro = new libroModelo();
    $data["libros"] = $libro->get_libros();
    require_once __DIR__ . '/../vista/buscador_libro.php';
?>