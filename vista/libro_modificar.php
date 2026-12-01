<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Modificar Libro</title>
</head>
<body>
<?php
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
    $modelo = new libro_modificarModelo();

    if(isset($_POST['btn_modificar'])){
        $isbn = $_POST['isbn'];
        $titulo = $_POST['titulo'];
        $id_autor = $_POST['id_autor'];
        $id_categoria = $_POST['id_categoria'];
        $anio = $_POST['anio'];
        $stock = $_POST['stock'];

        $sql = "UPDATE libros SET isbn='$isbn', titulo='$titulo', id_autor='$id_autor', id_categoria='$id_categoria', anio='$anio', stock='$stock' WHERE id_libro='$id'";
        $modelo->abcLibro($sql);
    }

    if(isset($_POST['btn_eliminar'])){
        $sql = "DELETE FROM libros WHERE id_libro='$id'";
        $modelo->abcLibro($sql);
        echo "<meta http-equiv='refresh' content='1; url=buscador_libroControlador.php'>";
    }

    $isbn = $modelo->campo($id, "isbn");
    $titulo = $modelo->campo($id, "titulo");
    $id_autor_actual = $modelo->campo($id, "id_autor");
    $id_categoria_actual = $modelo->campo($id, "id_categoria");
    $anio = $modelo->campo($id, "anio");
    $stock = $modelo->campo($id, "stock");
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">MODIFICAR / ELIMINAR LIBRO</h5>

            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-3 col-form-label">Id:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="id" name="id" value="<?php echo $id; ?>" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="isbn" class="col-sm-3 col-form-label">ISBN:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="isbn" name="isbn" value="<?php echo $isbn; ?>" pattern="[0-9\-]+" maxlength="20" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="titulo" class="col-sm-3 col-form-label">Título:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo $titulo; ?>" maxlength="100" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_autor" class="col-sm-3 col-form-label">Autor:</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="id_autor" name="id_autor" required>
                            <?php $modelo->llenar_combo_autor($id_autor_actual); ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_categoria" class="col-sm-3 col-form-label">Categoría:</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="id_categoria" name="id_categoria" required>
                            <?php $modelo->llenar_combo_categoria($id_categoria_actual); ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="anio" class="col-sm-3 col-form-label">Año:</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" id="anio" name="anio" value="<?php echo $anio; ?>" min="1500" max="2026" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="stock" class="col-sm-3 col-form-label">Stock:</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" id="stock" name="stock" value="<?php echo $stock; ?>" min="0" max="1000" required>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_modificar" type="submit" class="btn btn-primary mr-2">Modificar</button>
                        <button name="btn_eliminar" type="submit" class="btn btn-danger mr-2" onclick="return confirm('¿Seguro que deseas eliminar este libro?');">Eliminar</button>
                        <a href="buscador_libroControlador.php" class="btn btn-secondary">Regresar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>