<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Registro de Préstamos</title>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">REGISTRO DE PRÉSTAMOS</h5>

            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-4 col-form-label">Id:</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="id" name="id" placeholder="Automático" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_usuario" class="col-sm-4 col-form-label">Usuario:</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="id_usuario" name="id_usuario" required>
                            <option value="">Seleccione un usuario</option>
                            <?php
                                $prestamoModelo = new prestamo_abcModelo();
                                $prestamoModelo->llenar_combo_usuario();
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_libro" class="col-sm-4 col-form-label">Libro:</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="id_libro" name="id_libro" required>
                            <option value="">Seleccione un libro</option>
                            <?php
                                $prestamoModelo->llenar_combo_libro();
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="fecha_prestamo" class="col-sm-4 col-form-label">Fecha Préstamo:</label>
                    <div class="col-sm-8">
                        <input type="date" class="form-control" id="fecha_prestamo" name="fecha_prestamo" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="fecha_devolucion" class="col-sm-4 col-form-label">Fecha Devolución:</label>
                    <div class="col-sm-8">
                        <input type="date" class="form-control" id="fecha_devolucion" name="fecha_devolucion" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="estado" class="col-sm-4 col-form-label">Estado:</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="estado" name="estado" required>
                            <option value="Activo">Activo</option>
                            <option value="Devuelto">Devuelto</option>
                            <option value="Retrasado">Retrasado</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_nuevo" type="submit" class="btn btn-primary mr-2">Guardar</button>
                        <button type="reset" class="btn btn-secondary mr-2">Limpiar</button>
                        <a href="buscador_prestamoControlador.php" class="btn btn-success mr-2">Buscar</a>
                        <a href="menuControlador.php" class="btn btn-dark">Menú</a>
                    </div>
                </div>
            </form>

            <?php
                if(isset($_POST['btn_nuevo'])){
                    $id_usuario = $_POST['id_usuario'];
                    $id_libro = $_POST['id_libro'];
                    $fecha_prestamo = $_POST['fecha_prestamo'];
                    $fecha_devolucion = $_POST['fecha_devolucion'];
                    $estado = $_POST['estado'];

                    if($fecha_devolucion < $fecha_prestamo){
                        echo "<div class='alert alert-danger text-center mt-3'>La fecha de devolución no puede ser anterior a la fecha de préstamo</div>";
                    }else{
                        $sql = "INSERT INTO prestamos (id_usuario, id_libro, fecha_prestamo, fecha_devolucion, estado)
                                VALUES ('$id_usuario', '$id_libro', '$fecha_prestamo', '$fecha_devolucion', '$estado')";
                        $prestamoModelo = new prestamo_abcModelo();
                        $prestamoModelo->abcPrestamo($sql);
                    }
                }
            ?>
        </div>
    </div>
</div>
</body>
</html>