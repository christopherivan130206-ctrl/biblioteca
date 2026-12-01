<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Registro de Usuarios</title>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">REGISTRO DE USUARIOS</h5>
            
            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-3 col-form-label">Id:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="id" name="id" placeholder="Automático" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="nombre" class="col-sm-3 col-form-label">Nombres:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nombre" name="nombre" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios" maxlength="40" required autofocus>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="apellidos" class="col-sm-3 col-form-label">Apellidos:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="apellidos" name="apellidos" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios" maxlength="40" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_tipo" class="col-sm-3 col-form-label">Tipo:</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="id_tipo" name="id_tipo" required>
                            <option value="">Seleccione un tipo</option>
                            <?php
                                $usuarioModelo = new usuario_abcModelo();
                                $usuarioModelo->llenar_combo_tipo();
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="email" class="col-sm-3 col-form-label">Email:</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" id="email" name="email" maxlength="60" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="password" class="col-sm-3 col-form-label">Password:</label>
                    <div class="col-sm-9">
                        <input type="password" class="form-control" id="password" name="password" minlength="6" maxlength="20" required>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_nuevo" type="submit" class="btn btn-primary mr-2">Guardar</button>
                        <button type="reset" class="btn btn-secondary mr-2">Limpiar</button>
                        <a href="buscador_userControlador.php" class="btn btn-success mr-2">Buscar</a>
                        <a href="menuControlador.php" class="btn btn-dark">Menú</a>
                    </div>
                </div>
            </form>

            <?php
                if(isset($_POST['btn_nuevo'])){
                    $nombre = $_POST['nombre'];
                    $apellidos = $_POST['apellidos'];
                    $id_tipo = $_POST['id_tipo'];
                    $email = $_POST['email'];
                    $password = $_POST['password'];

                    $sql = "INSERT INTO usuarios (nombres, apellidos, id_tipo, email, password)
                            VALUES ('$nombre', '$apellidos', '$id_tipo', '$email', '$password')";
                    $usuarioModelo = new usuario_abcModelo();
                    $usuarioModelo->abcUsuario($sql);
                }   
            ?>
        </div>
    </div>
</div>
</body>
</html>