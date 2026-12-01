<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Registro de Categorías</title>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">REGISTRO DE CATEGORÍAS</h5>

            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-3 col-form-label">Id:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="id" name="id" placeholder="Automático" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="nombre" class="col-sm-3 col-form-label">Nombre:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nombre" name="nombre" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios" maxlength="50" required autofocus>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="descripcion" class="col-sm-3 col-form-label">Descripción:</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="150" required></textarea>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_nuevo" type="submit" class="btn btn-primary mr-2">Guardar</button>
                        <button type="reset" class="btn btn-secondary mr-2">Limpiar</button>
                        <a href="buscador_categoriaControlador.php" class="btn btn-success mr-2">Buscar</a>
                        <a href="menuControlador.php" class="btn btn-dark">Menú</a>
                    </div>
                </div>
            </form>

            <?php
                if(isset($_POST['btn_nuevo'])){
                    $nombre = $_POST['nombre'];
                    $descripcion = $_POST['descripcion'];

                    $sql = "INSERT INTO categorias (nombre, descripcion)
                            VALUES ('$nombre', '$descripcion')";
                    $categoriaModelo = new categoria_abcModelo();
                    $categoriaModelo->abcCategoria($sql);
                }
            ?>
        </div>
    </div>
</div>
</body>
</html>