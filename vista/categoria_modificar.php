<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Modificar Categoría</title>
</head>
<body>
<?php
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
    $modelo = new categoria_modificarModelo();

    if(isset($_POST['btn_modificar'])){
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];

        $sql = "UPDATE categorias SET nombre='$nombre', descripcion='$descripcion' WHERE id_categoria='$id'";
        $modelo->abcCategoria($sql);
    }

    if(isset($_POST['btn_eliminar'])){
        $sql = "DELETE FROM categorias WHERE id_categoria='$id'";
        $modelo->abcCategoria($sql);
        echo "<meta http-equiv='refresh' content='1; url=buscador_categoriaControlador.php'>";
    }

    $nombre = $modelo->campo($id, "nombre");
    $descripcion = $modelo->campo($id, "descripcion");
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">MODIFICAR / ELIMINAR CATEGORÍA</h5>

            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-3 col-form-label">Id:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="id" name="id" value="<?php echo $id; ?>" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="nombre" class="col-sm-3 col-form-label">Nombre:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $nombre; ?>" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="50" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="descripcion" class="col-sm-3 col-form-label">Descripción:</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="150" required><?php echo $descripcion; ?></textarea>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_modificar" type="submit" class="btn btn-primary mr-2">Modificar</button>
                        <button name="btn_eliminar" type="submit" class="btn btn-danger mr-2" onclick="return confirm('¿Seguro que deseas eliminar esta categoría?');">Eliminar</button>
                        <a href="buscador_categoriaControlador.php" class="btn btn-secondary">Regresar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>