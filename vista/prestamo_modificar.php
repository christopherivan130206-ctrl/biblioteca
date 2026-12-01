<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Modificar Préstamo</title>
</head>
<body>
<?php
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
    $modelo = new prestamo_modificarModelo();

    if(isset($_POST['btn_modificar'])){
        $id_usuario = $_POST['id_usuario'];
        $id_libro = $_POST['id_libro'];
        $fecha_prestamo = $_POST['fecha_prestamo'];
        $fecha_devolucion = $_POST['fecha_devolucion'];
        $estado = $_POST['estado'];

        if($fecha_devolucion < $fecha_prestamo){
            echo "<div class='container mt-3'><div class='alert alert-danger text-center'>La fecha de devolución no puede ser anterior a la fecha de préstamo</div></div>";
        }else{
            $sql = "UPDATE prestamos SET id_usuario='$id_usuario', id_libro='$id_libro', fecha_prestamo='$fecha_prestamo', fecha_devolucion='$fecha_devolucion', estado='$estado' WHERE id_prestamo='$id'";
            $modelo->abcPrestamo($sql);
        }
    }

    if(isset($_POST['btn_eliminar'])){
        $sql = "DELETE FROM prestamos WHERE id_prestamo='$id'";
        $modelo->abcPrestamo($sql);
        echo "<meta http-equiv='refresh' content='1; url=buscador_prestamoControlador.php'>";
    }

    $id_usuario_actual = $modelo->campo($id, "id_usuario");
    $id_libro_actual = $modelo->campo($id, "id_libro");
    $fecha_prestamo = $modelo->campo($id, "fecha_prestamo");
    $fecha_devolucion = $modelo->campo($id, "fecha_devolucion");
    $estado = $modelo->campo($id, "estado");
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">MODIFICAR / ELIMINAR PRÉSTAMO</h5>

            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-4 col-form-label">Id:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="id" name="id" value="<?php echo $id; ?>" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_usuario" class="col-sm-4 col-form-label">Usuario:</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="id_usuario" name="id_usuario" required>
                            <?php $modelo->llenar_combo_usuario($id_usuario_actual); ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_libro" class="col-sm-4 col-form-label">Libro:</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="id_libro" name="id_libro" required>
                            <?php $modelo->llenar_combo_libro($id_libro_actual); ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="fecha_prestamo" class="col-sm-4 col-form-label">Fecha Préstamo:</label>
                    <div class="col-sm-8">
                        <input type="date" class="form-control" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo $fecha_prestamo; ?>" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="fecha_devolucion" class="col-sm-4 col-form-label">Fecha Devolución:</label>
                    <div class="col-sm-8">
                        <input type="date" class="form-control" id="fecha_devolucion" name="fecha_devolucion" value="<?php echo $fecha_devolucion; ?>" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="estado" class="col-sm-4 col-form-label">Estado:</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="estado" name="estado" required>
                            <option value="Activo" <?php if($estado == 'Activo') echo 'selected'; ?>>Activo</option>
                            <option value="Devuelto" <?php if($estado == 'Devuelto') echo 'selected'; ?>>Devuelto</option>
                            <option value="Retrasado" <?php if($estado == 'Retrasado') echo 'selected'; ?>>Retrasado</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_modificar" type="submit" class="btn btn-primary mr-2">Modificar</button>
                        <button name="btn_eliminar" type="submit" class="btn btn-danger mr-2" onclick="return confirm('¿Seguro que deseas eliminar este préstamo?');">Eliminar</button>
                        <a href="buscador_prestamoControlador.php" class="btn btn-secondary">Regresar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>