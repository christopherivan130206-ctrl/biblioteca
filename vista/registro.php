<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Registro - Biblioteca</title>
</head>
<body>
    <div class="container" style="background-color: #c5e6ff; width:70%; border: 1px solid #91a5da; margin-top: 40px;">
        <form method="POST">
            <div class="row">
                <div class="col-md-12 text-center pt-4">
                    <span class="font-weight-bold" style="font-size: 24px;">REGISTRO DE NUEVO USUARIO</span>
                </div>
            </div>

            <hr>

            <?php
                if(isset($_POST['btn_registrar'])){
                    $nombres = $_POST['txt_nombres'];
                    $apellidos = $_POST['txt_apellidos'];
                    $email = $_POST['txt_email'];
                    $password = $_POST['txt_password'];
                    $confirmar = $_POST['txt_confirmar'];

                    $modelo = new RegistroModelo();

                    if($password !== $confirmar){
                        echo "<div class='alert alert-danger text-center'>Las contraseñas no coinciden</div>";
                    }elseif($modelo->existe_email($email) > 0){
                        echo "<div class='alert alert-warning text-center'>Este correo electrónico ya está registrado</div>";
                    }else{
                        $modelo->registrar_usuario($nombres, $apellidos, $email, $password);
                        echo "<meta http-equiv='refresh' content='2; url=loginControlador.php'>";
                    }
                }
            ?>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label>Nombres:</label>
                    <input type="text" name="txt_nombres" class="form-control" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios" maxlength="40" required autofocus>
                </div>
                <div class="col-md-6">
                    <label>Apellidos:</label>
                    <input type="text" name="txt_apellidos" class="form-control" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+" title="Solo letras y espacios" maxlength="40" required>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <label>Correo electrónico:</label>
                    <input type="email" name="txt_email" class="form-control" placeholder="ejemplo@correo.com" maxlength="60" required>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label>Contraseña:</label>
                    <input type="password" name="txt_password" class="form-control" placeholder="Mínimo 6 caracteres" minlength="6" maxlength="20" required>
                </div>
                <div class="col-md-6">
                    <label>Confirmar contraseña:</label>
                    <input type="password" name="txt_confirmar" class="form-control" placeholder="Repite tu contraseña" minlength="6" maxlength="20" required>
                </div>
            </div>

            <hr>

            <div class="row pt-2 pb-4 text-center">
                <div class="col-md-12">
                    <button style="width:150px;" name="btn_registrar" type="submit" class="btn btn-primary mr-2">Registrarse</button>
                    <a style="width:150px;" href="loginControlador.php" class="btn btn-secondary">Volver al Login</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>