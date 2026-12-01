<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Modificar Autor</title>
</head>
<body>
<?php
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
    $modelo = new autor_modificarModelo();

    if(isset($_POST['btn_modificar'])){
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $nacionalidad = $_POST['nacionalidad'];

        $sql = "UPDATE autores SET nombres='$nombres', apellidos='$apellidos', nacionalidad='$nacionalidad' WHERE id_autor='$id'";
        $modelo->abcAutor($sql);
    }

    if(isset($_POST['btn_eliminar'])){
        $sql = "DELETE FROM autores WHERE id_autor='$id'";
        $modelo->abcAutor($sql);
        echo "<meta http-equiv='refresh' content='1; url=buscador_autorControlador.php'>";
    }

    $nombres = $modelo->campo($id, "nombres");
    $apellidos = $modelo->campo($id, "apellidos");
    $nacionalidad = $modelo->campo($id, "nacionalidad");
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">MODIFICAR / ELIMINAR AUTOR</h5>

            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-3 col-form-label">Id:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="id" name="id" value="<?php echo $id; ?>" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="nombres" class="col-sm-3 col-form-label">Nombres:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo $nombres; ?>" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="50" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="apellidos" class="col-sm-3 col-form-label">Apellidos:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $apellidos; ?>" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="50" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="nacionalidad" class="col-sm-3 col-form-label">Nacionalidad:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nacionalidad" name="nacionalidad" value="<?php echo $nacionalidad; ?>" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="40" required>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_modificar" type="submit" class="btn btn-primary mr-2">Modificar</button>
                        <button name="btn_eliminar" type="submit" class="btn btn-danger mr-2" onclick="return confirm('¿Seguro que deseas eliminar este autor?');">Eliminar</button>
                        <a href="buscador_autorControlador.php" class="btn btn-secondary">Regresar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>