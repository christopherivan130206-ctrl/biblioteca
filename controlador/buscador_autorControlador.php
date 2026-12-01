<?php
    require_once __DIR__ . '/../config/connect_db.php';
    require_once __DIR__ . '/../modelo/autorModelo.php';
    $autor = new autorModelo();
    $data["autores"] = $autor->get_autores();
    require_once __DIR__ . '/../vista/buscador_autor.php';
?>