<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../config/BD.php';
require_once __DIR__ . '/../modelo/loginModelo.php';

if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    $_SESSION = [];
    session_unset();
    session_destroy();
    header("Location: loginControlador.php");
    exit();
}

$mensaje_login = "";

if (isset($_POST['btn_ingresar'])) {
    $validacion = new LoginModelo();
    $acceso = (int)$validacion->validar_usuarios();

    if ($acceso > 0) {
        $_SESSION['id_usuario'] = (int)$validacion->recuperar_usuarios();
        $_SESSION['id_tipo']    = (int)$validacion->recuperar_tipo_usuario();

        $mensaje_login = "<div class='row'>
                            <div class='col-md-12 text-center p-2' style='color: #ffffff; background-color: #28a745;'>
                                Bienvenido al sistema
                            </div>
                            <meta http-equiv='refresh' content='1; url=menuControlador.php'>
                          </div>";
    } else {
        $mensaje_login = "<div class='row'>
                            <div class='col-md-12 text-center p-2' style='color: #ffffff; background-color: #dc3545;'>
                                Usuario o contraseña incorrectos
                            </div>
                          </div>";
    }
}

require_once __DIR__ . '/../vista/login.php';
?>