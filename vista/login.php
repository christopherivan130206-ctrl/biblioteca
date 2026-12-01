<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Acceso - Biblioteca</title>
</head>
<body>
    <div class="container" style="background-color: #c5e6ff; width:70%; border: 1px solid #91a5da; margin-top: 50px;">
        <form method="post">
        <div class="row">
            <div class="col-md-12 text-center pt-4">
                <span class="font-weight-bold" style="font-size: 24px;">ACCESO AL SISTEMA BIBLIOTECA</span>
            </div>
        </div>
        
        <hr>

        <?php
            if(isset($_POST['btn_ingresar'])){
                $validacion = new LoginModelo();
                $acceso = $validacion->validar_usuarios();
                $id_usuario = $validacion->recuperar_usuarios();
                if($acceso > 0){
                    echo "<div class='row'> 
                            <div class='col-md-12 text-center p-2' style='color: #ffffff; background-color: #07a52c;'>
                            Bienvenido al sistema</div>
                            <meta http-equiv='refresh' content='2; url=menuControlador.php?id_usuario=$id_usuario'>
                        </div>"; 
                }else{
                    echo "<div class='row'> 
                            <div class='col-md-12 text-center p-2' style='color: #ffffff; background-color: #821313;'>
                            Usuario o contraseña incorrectos</div>
                        </div>"; 
                }
            }
        ?>        
        <div class="row mt-3">
            <div class="col-md-12">
                <label>Correo electrónico:</label>
                <input type="email" name="txt_usuario" class="form-control" placeholder="ejemplo@biblioteca.com" required autofocus>
            </div>    
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <label>Contraseña:</label>
                <input type="password" name="txt_contraseña" class="form-control" placeholder="Mínimo 6 caracteres" minlength="6" maxlength="20" required>
            </div>    
        </div>

        <hr>
        
        <div class="row pt-2 pb-4 text-center">
            <div class="col-md-12">
                <button style="width:140px;" name="btn_ingresar" type="submit" class="btn btn-primary mr-2">Ingresar</button>
                <button style="width:140px;" type="reset" class="btn btn-secondary">Limpiar</button>
            </div>    
        </div>

        <div class="row pb-3 text-center">
            <div class="col-md-12">
                <span>¿No tienes cuenta? </span>
                <a href="registroControlador.php" class="font-weight-bold">Regístrate aquí</a>
            </div>
        </div>
        
        </form>
    </div>
</body>
</html>