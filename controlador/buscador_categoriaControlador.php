<?php
    require_once __DIR__ . '/../config/connect_db.php';
    require_once __DIR__ . '/../modelo/categoriaModelo.php';
    $categoria = new categoriaModelo();
    $data["categorias"] = $categoria->get_categorias();
    require_once __DIR__ . '/../vista/buscador_categoria.php';
?>