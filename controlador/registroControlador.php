<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../config/BD.php';

$conexion = Conectar::conexion();
$mensaje_registro = "";
$valores = [
    'nombres'   => '',
    'apellidos' => '',
    'email'     => ''
];

if (isset($_POST['btn_registrar'])) {
    $valores['nombres']   = trim($_POST['txt_nombres'] ?? '');
    $valores['apellidos'] = trim($_POST['txt_apellidos'] ?? '');
    $valores['email']     = trim($_POST['txt_email'] ?? '');
    $password             = $_POST['txt_password'] ?? '';
    $confirmar            = $_POST['txt_confirmar'] ?? '';

    if ($valores['nombres'] === '' || $valores['apellidos'] === '' || $valores['email'] === '' || $password === '') {
        $mensaje_registro = "<div class='alert alert-danger text-center mt-3'>Completa todos los campos obligatorios.</div>";
    } elseif ($password !== $confirmar) {
        $mensaje_registro = "<div class='alert alert-warning text-center mt-3'>Las contraseñas no coinciden.</div>";
    } else {
        $nombres_sql   = $conexion->real_escape_string($valores['nombres']);
        $apellidos_sql = $conexion->real_escape_string($valores['apellidos']);
        $email_sql     = $conexion->real_escape_string($valores['email']);
        $password_sql  = $conexion->real_escape_string($password);

        $sqlExiste = "SELECT id_usuario FROM usuarios WHERE email = '$email_sql' LIMIT 1";
        $resExiste = $conexion->query($sqlExiste);

        if ($resExiste && $resExiste->num_rows > 0) {
            $mensaje_registro = "<div class='alert alert-warning text-center mt-3'>Ese correo electrónico ya está registrado.</div>";
        } else {
            $sqlInsert = "INSERT INTO usuarios (nombres, apellidos, email, password, id_tipo)
                          VALUES ('$nombres_sql', '$apellidos_sql', '$email_sql', '$password_sql', 2)";

            if ($conexion->query($sqlInsert)) {
                $mensaje_registro = "<div class='alert alert-success text-center mt-3'>
                                        Cuenta creada correctamente. Ya puedes iniciar sesión.
                                     </div>
                                     <meta http-equiv='refresh' content='1.5; url=loginControlador.php'>";
                $valores = ['nombres' => '', 'apellidos' => '', 'email' => ''];
            } else {
                $mensaje_registro = "<div class='alert alert-danger text-center mt-3'>No se pudo completar el registro.</div>";
            }
        }
    }
}

require_once __DIR__ . '/../vista/registro.php';