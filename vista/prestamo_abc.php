<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$id_tipo_sesion    = isset($_SESSION['id_tipo']) ? (int)$_SESSION['id_tipo'] : 2;
$id_usuario_sesion = isset($_SESSION['id_usuario']) ? (int)$_SESSION['id_usuario'] : 0;
$prestamoModelo    = new prestamo_abcModelo();
$mensaje           = "";

if (isset($_POST['btn_nuevo'])) {
    $id_usuario       = ($id_tipo_sesion === 2) ? $id_usuario_sesion : (int)$_POST['id_usuario'];
    $id_libro         = (int)$_POST['id_libro'];
    $fecha_prestamo   = $_POST['fecha_prestamo'];
    $fecha_devolucion = $_POST['fecha_devolucion'];
    $estado           = ($id_tipo_sesion === 2) ? 'Activo' : $_POST['estado'];
    $stockActual      = $prestamoModelo->obtenerStockLibro($id_libro);

    if ($id_usuario <= 0) {
        $mensaje = "<div class='alert alert-danger mt-3 text-center'>Usuario no válido.</div>";
    } elseif ($fecha_devolucion < $fecha_prestamo) {
        $mensaje = "<div class='alert alert-danger mt-3 text-center'>La devolución no puede ser antes del préstamo.</div>";
    } elseif ($stockActual <= 0) {
        $mensaje = "<div class='alert alert-warning mt-3 text-center'>Sin stock disponible para este libro.</div>";
    } elseif ($id_tipo_sesion === 2 && $prestamoModelo->tienePrestamoActivo($id_usuario)) {
        $mensaje = "<div class='alert alert-warning mt-3 text-center'>Solo puedes tener 1 préstamo activo a la vez.</div>";
    } else {
        $sql = "INSERT INTO prestamos (id_usuario, id_libro, fecha_prestamo, fecha_devolucion, estado)
                VALUES ('$id_usuario', '$id_libro', '$fecha_prestamo', '$fecha_devolucion', '$estado')";
        ob_start();
        $prestamoModelo->abcPrestamo($sql);
        $mensaje = ob_get_clean();
        if ($estado === 'Activo') $prestamoModelo->descontarStockLibro($id_libro);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/estilo.css">
    <title>Registro de Préstamos</title>
</head>
<body>
<div class="container mt-5" style="max-width: 560px;">
    <div class="p-4 caja-biblio">
        <h4 class="titulo-biblio text-center mb-4">REGISTRO DE PRÉSTAMOS</h4>
        <form method="POST">
            <div class="form-group">
                <label for="id">Id:</label>
                <input type="text" class="form-control" id="id" name="id" placeholder="Automático" readonly>
            </div>

            <?php if ($id_tipo_sesion === 1): ?>
                <div class="form-group">
                    <label for="id_usuario">Usuario:</label>
                    <select class="form-control" id="id_usuario" name="id_usuario" required>
                        <option value="">Seleccione un usuario</option>
                        <?php $prestamoModelo->llenar_combo_usuario(); ?>
                    </select>
                </div>
            <?php else: ?>
                <input type="hidden" name="id_usuario" value="<?php echo $id_usuario_sesion; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="id_libro">Libro:</label>
                <select class="form-control" id="id_libro" name="id_libro" required>
                    <option value="">Seleccione un libro</option>
                    <?php $prestamoModelo->llenar_combo_libro(); ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="fecha_prestamo">Fecha Préstamo:</label>
                    <input type="date" class="form-control" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="fecha_devolucion">Fecha Devolución:</label>
                    <input type="date" class="form-control" id="fecha_devolucion" name="fecha_devolucion" required>
                </div>
            </div>

            <?php if ($id_tipo_sesion === 1): ?>
                <div class="form-group">
                    <label for="estado">Estado:</label>
                    <select class="form-control" id="estado" name="estado" required>
                        <option value="Activo">Activo</option>
                        <option value="Devuelto">Devuelto</option>
                        <option value="Retrasado">Retrasado</option>
                    </select>
                </div>
            <?php else: ?>
                <input type="hidden" name="estado" value="Activo">
            <?php endif; ?>

            <div class="text-center mt-4">
                <button name="btn_nuevo" type="submit" class="btn btn-oak mr-2 mb-2">Guardar</button>
                <button type="reset" class="btn btn-outline-secondary mr-2 mb-2">Limpiar</button>
                <a href="buscador_prestamoControlador.php" class="btn btn-sage mr-2 mb-2">Buscar</a>
                <a href="menuControlador.php" class="btn btn-amber mb-2">Menú</a>
            </div>
        </form>
        <?php if (!empty($mensaje)) echo $mensaje; ?>
    </div>
</div>
</body>
</html>