<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/estilo.css">
    <title>Acceso - Biblioteca</title>
</head>
<body>
<div class="container mt-5" style="max-width: 480px;">
    <div class="p-4 caja-biblio">
        <h4 class="text-center titulo-biblio mb-3">ACCESO BIBLIOTECA</h4>
        <hr>

        <?php if (!empty($mensaje_login)) echo $mensaje_login; ?>

        <form method="post" action="loginControlador.php">
            <div class="form-group">
                <label for="txt_usuario">Correo electrónico:</label>
                <input id="txt_usuario" type="email" name="txt_usuario" class="form-control" required autofocus>
            </div>

            <div class="form-group">
                <label for="txt_contraseña">Contraseña:</label>
                <input id="txt_contraseña" type="password" name="txt_contraseña" class="form-control" minlength="6" maxlength="20" required>
            </div>

            <div class="text-center mt-4">
                <button name="btn_ingresar" type="submit" class="btn btn-oak px-4 mr-2">Ingresar</button>
                <button type="reset" class="btn btn-outline-secondary px-4">Limpiar</button>
            </div>

            <div class="text-center mt-3">
                <small>¿No tienes cuenta? <a href="registroControlador.php" class="sub-acento font-weight-bold">Regístrate aquí</a></small>
                <br>
                <small><a href="inicio.php" class="text-muted">← Volver al inicio</a></small>
            </div>
        </form>
    </div>
</div>
</body>
</html>