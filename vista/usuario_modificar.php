<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Modificar Usuario</title>
</head>
<body>
<?php
    $id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
    $modelo = new usuario_modificarModelo();

    if(isset($_POST['btn_modificar'])){
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $id_tipo = $_POST['id_tipo'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "UPDATE usuarios SET nombres='$nombre', apellidos='$apellidos', id_tipo='$id_tipo', email='$email', password='$password' WHERE id_usuario='$id'";
        $modelo->abcUsuario($sql);
    }

    if(isset($_POST['btn_eliminar'])){
        $sql = "DELETE FROM usuarios WHERE id_usuario='$id'";
        $modelo->abcUsuario($sql);
        echo "<meta http-equiv='refresh' content='1; url=buscador_userControlador.php'>";
    }

    $nombres = $modelo->campo($id, "nombres");
    $apellidos = $modelo->campo($id, "apellidos");
    $id_tipo_actual = $modelo->campo($id, "usuarios.id_tipo");
    $email = $modelo->campo($id, "email");
    $password = $modelo->campo($id, "password");
?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">MODIFICAR / ELIMINAR USUARIO</h5>
            
            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-3 col-form-label">Id:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="id" name="id" value="<?php echo $id; ?>" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="nombre" class="col-sm-3 col-form-label">Nombres:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $nombres; ?>" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="40" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="apellidos" class="col-sm-3 col-form-label">Apellidos:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $apellidos; ?>" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" maxlength="40" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_tipo" class="col-sm-3 col-form-label">Tipo:</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="id_tipo" name="id_tipo" required>
                            <?php $modelo->llenar_combo_tipo($id_tipo_actual); ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="email" class="col-sm-3 col-form-label">Email:</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" maxlength="60" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="password" class="col-sm-3 col-form-label">Password:</label>
                    <div class="col-sm-9">
                        <input type="password" class="form-control" id="password" name="password" value="<?php echo $password; ?>" minlength="6" maxlength="20" required>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_modificar" type="submit" class="btn btn-primary mr-2">Modificar</button>
                        <button name="btn_eliminar" type="submit" class="btn btn-danger mr-2" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</button>
                        <a href="buscador_userControlador.php" class="btn btn-secondary">Regresar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>