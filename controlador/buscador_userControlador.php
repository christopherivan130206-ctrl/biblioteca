<?php
    require_once __DIR__ . '/../config/connect_db.php';
    require_once __DIR__ . '/../modelo/usuarioModelo.php';
    $usuario = new usuarioModelo();
    $data["usuarito"] = $usuario->get_usuarios();
    require_once __DIR__ . '/../vista/buscador_user.php';
?>