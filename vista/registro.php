<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/estilo.css">
    <title>Registro - Biblioteca</title>
</head>
<body>
<div class="container mt-5 mb-5" style="max-width: 520px;">
    <div class="p-4 caja-biblio">
        <h4 class="text-center titulo-biblio mb-3">CREAR CUENTA</h4>
        <hr>

        <?php if (!empty($mensaje_registro)) echo $mensaje_registro; ?>

        <form method="post" action="registroControlador.php">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="txt_nombres">Nombres:</label>
                    <input id="txt_nombres" type="text" name="txt_nombres" class="form-control"
                           value="<?php echo htmlspecialchars($valores['nombres']); ?>" required autofocus>
                </div>
                <div class="form-group col-md-6">
                    <label for="txt_apellidos">Apellidos:</label>
                    <input id="txt_apellidos" type="text" name="txt_apellidos" class="form-control"
                           value="<?php echo htmlspecialchars($valores['apellidos']); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="txt_email">Correo electrónico:</label>
                <input id="txt_email" type="email" name="txt_email" class="form-control"
                       value="<?php echo htmlspecialchars($valores['email']); ?>"
                       placeholder="ejemplo@biblioteca.com" required>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="txt_password">Contraseña:</label>
                    <input id="txt_password" type="password" name="txt_password" class="form-control"
                           minlength="6" maxlength="20" placeholder="Mínimo 6 caracteres" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="txt_confirmar">Confirmar contraseña:</label>
                    <input id="txt_confirmar" type="password" name="txt_confirmar" class="form-control"
                           minlength="6" maxlength="20" required>
                </div>
            </div>

            <div class="text-center mt-4">
                <button name="btn_registrar" type="submit" class="btn btn-oak px-4 mr-2">Registrarse</button>
                <button type="reset" class="btn btn-outline-secondary px-4">Limpiar</button>
            </div>

            <div class="text-center mt-3">
                <small>¿Ya tienes cuenta? <a href="loginControlador.php" class="sub-acento font-weight-bold">Inicia sesión</a></small>
                <br>
                <small><a href="inicio.php" class="text-muted">← Volver al inicio</a></small>
            </div>
        </form>
    </div>
</div>
</body>
</html>