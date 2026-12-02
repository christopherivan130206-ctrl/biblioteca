<?php
$modelo = new usuario_abcModelo();
$mensaje = "";
if (isset($_POST['btn_nuevo'])) {
    $db = Conectar::conexion();
    $nombres  = $db->real_escape_string($_POST['txt_nombres']);
    $apellido = $db->real_escape_string($_POST['txt_apellidos']);
    $email    = $db->real_escape_string($_POST['txt_email']);
    $password = $db->real_escape_string($_POST['txt_password']);
    $id_tipo  = (int)$_POST['id_tipo'];
    ob_start();
    $modelo->abcUsuario("INSERT INTO usuarios (nombres, apellidos, email, password, id_tipo) VALUES ('$nombres', '$apellido', '$email', '$password', '$id_tipo')");
    $mensaje = ob_get_clean();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/estilo.css">
    <title>Registro de Usuarios</title>
</head>
<body>
<div class="container mt-5 mb-5" style="max-width: 580px;">
    <div class="p-4 caja-biblio">
        <h4 class="titulo-biblio text-center mb-4">REGISTRO DE USUARIOS</h4>
        <form method="POST">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="txt_nombres">Nombres:</label>
                    <input type="text" class="form-control" id="txt_nombres" name="txt_nombres" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="txt_apellidos">Apellidos:</label>
                    <input type="text" class="form-control" id="txt_apellidos" name="txt_apellidos" required>
                </div>
            </div>
            <div class="form-group">
                <label for="txt_email">Correo:</label>
                <input type="email" class="form-control" id="txt_email" name="txt_email" required>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="txt_password">Contraseña:</label>
                    <input type="password" class="form-control" id="txt_password" name="txt_password" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="id_tipo">Tipo:</label>
                    <select class="form-control" id="id_tipo" name="id_tipo" required>
                        <option value="2">Usuario</option>
                        <option value="1">Administrador</option>
                    </select>
                </div>
            </div>
            <div class="text-center mt-4">
                <button name="btn_nuevo" type="submit" class="btn btn-oak mr-2 mb-2">Guardar</button>
                <button type="reset" class="btn btn-outline-secondary mr-2 mb-2">Limpiar</button>
                <a href="menuControlador.php" class="btn btn-amber mb-2">Menú</a>
            </div>
        </form>
        <?php if (!empty($mensaje)) echo $mensaje; ?>
    </div>
</div>
</body>
</html>