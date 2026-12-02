<?php
$id     = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
$modelo = new prestamo_modificarModelo();
$alerta = "";

if (isset($_POST['btn_modificar'])) {
    $id_usuario       = $_POST['id_usuario'];
    $id_libro         = $_POST['id_libro'];
    $fecha_prestamo   = $_POST['fecha_prestamo'];
    $fecha_devolucion = $_POST['fecha_devolucion'];
    $estado           = $_POST['estado'];

    if ($fecha_devolucion < $fecha_prestamo) {
        $alerta = "<div class='alert alert-danger text-center mt-3'>La devolución no puede ser antes del préstamo.</div>";
    } else {
        $sql = "UPDATE prestamos SET id_usuario='$id_usuario', id_libro='$id_libro',
                fecha_prestamo='$fecha_prestamo', fecha_devolucion='$fecha_devolucion', estado='$estado'
                WHERE id_prestamo='$id'";
        ob_start();
        $modelo->abcPrestamo($sql);
        $alerta = ob_get_clean();
    }
}

if (isset($_POST['btn_eliminar'])) {
    $sql = "DELETE FROM prestamos WHERE id_prestamo='$id'";
    ob_start();
    $modelo->abcPrestamo($sql);
    $alerta = ob_get_clean() . "<meta http-equiv='refresh' content='1; url=buscador_prestamoControlador.php'>";
}

$id_usuario_actual = $modelo->campo($id, "id_usuario");
$id_libro_actual   = $modelo->campo($id, "id_libro");
$fecha_prestamo    = $modelo->campo($id, "fecha_prestamo");
$fecha_devolucion  = $modelo->campo($id, "fecha_devolucion");
$estado            = $modelo->campo($id, "estado");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/estilo.css">
    <title>Modificar Préstamo</title>
</head>
<body>
<div class="container mt-5" style="max-width: 560px;">
    <div class="p-4 caja-biblio">
        <h4 class="titulo-biblio text-center mb-4">MODIFICAR / ELIMINAR PRÉSTAMO</h4>
        <form method="POST">
            <div class="form-group">
                <label for="id">Id:</label>
                <input type="text" class="form-control" id="id" name="id" value="<?php echo htmlspecialchars($id); ?>" readonly>
            </div>

            <div class="form-group">
                <label for="id_usuario">Usuario:</label>
                <select class="form-control" id="id_usuario" name="id_usuario" required>
                    <?php $modelo->llenar_combo_usuario($id_usuario_actual); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_libro">Libro:</label>
                <select class="form-control" id="id_libro" name="id_libro" required>
                    <?php $modelo->llenar_combo_libro($id_libro_actual); ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="fecha_prestamo">Fecha Préstamo:</label>
                    <input type="date" class="form-control" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo htmlspecialchars($fecha_prestamo); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="fecha_devolucion">Fecha Devolución:</label>
                    <input type="date" class="form-control" id="fecha_devolucion" name="fecha_devolucion" value="<?php echo htmlspecialchars($fecha_devolucion); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="estado">Estado:</label>
                <select class="form-control" id="estado" name="estado" required>
                    <option value="Activo" <?php if($estado == 'Activo') echo 'selected'; ?>>Activo</option>
                    <option value="Devuelto" <?php if($estado == 'Devuelto') echo 'selected'; ?>>Devuelto</option>
                    <option value="Retrasado" <?php if($estado == 'Retrasado') echo 'selected'; ?>>Retrasado</option>
                </select>
            </div>

            <div class="text-center mt-4">
                <button name="btn_modificar" type="submit" class="btn btn-oak mr-2 mb-2">Modificar</button>
                <button name="btn_eliminar" type="submit" class="btn btn-mauve mr-2 mb-2" onclick="return confirm('¿Seguro que deseas eliminar este préstamo?');">Eliminar</button>
                <a href="buscador_prestamoControlador.php" class="btn btn-outline-secondary mb-2">Regresar</a>
            </div>
        </form>
        <?php if (!empty($alerta)) echo $alerta; ?>
    </div>
</div>
</body>
</html>