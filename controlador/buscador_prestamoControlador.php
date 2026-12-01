<?php
    require_once __DIR__ . '/../config/connect_db.php';
    require_once __DIR__ . '/../modelo/prestamoModelo.php';
    $prestamo = new prestamoModelo();
    $data["prestamos"] = $prestamo->get_prestamos();
    require_once __DIR__ . '/../vista/buscador_prestamo.php';
?>