<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Registro de Autores</title>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">REGISTRO DE AUTORES</h5>

            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-3 col-form-label">Id:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="id" name="id" placeholder="Automático" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="nombres" class="col-sm-3 col-form-label">Nombres:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nombres" name="nombres" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios" maxlength="50" required autofocus>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="apellidos" class="col-sm-3 col-form-label">Apellidos:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="apellidos" name="apellidos" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios" maxlength="50" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="nacionalidad" class="col-sm-3 col-form-label">Nacionalidad:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nacionalidad" name="nacionalidad" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios" maxlength="40" required>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_nuevo" type="submit" class="btn btn-primary mr-2">Guardar</button>
                        <button type="reset" class="btn btn-secondary mr-2">Limpiar</button>
                        <a href="buscador_autorControlador.php" class="btn btn-success mr-2">Buscar</a>
                        <a href="menuControlador.php" class="btn btn-dark">Menú</a>
                    </div>
                </div>
            </form>

            <?php
                if(isset($_POST['btn_nuevo'])){
                    $nombres = $_POST['nombres'];
                    $apellidos = $_POST['apellidos'];
                    $nacionalidad = $_POST['nacionalidad'];

                    $sql = "INSERT INTO autores (nombres, apellidos, nacionalidad)
                            VALUES ('$nombres', '$apellidos', '$nacionalidad')";
                    $autorModelo = new autor_abcModelo();
                    $autorModelo->abcAutor($sql);
                }
            ?>
        </div>
    </div>
</div>
</body>
</html>