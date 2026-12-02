<?php
$modelo = new categoria_abcModelo();
$mensaje = "";
if (isset($_POST['btn_nuevo'])) {
    $db = Conectar::conexion();
    $nombre = $db->real_escape_string($_POST['txt_nombre']);
    ob_start();
    $modelo->abcCategoria("INSERT INTO categorias (nombre) VALUES ('$nombre')");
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
    <title>Registro de Categorías</title>
</head>
<body>
<div class="container mt-5 mb-5" style="max-width: 520px;">
    <div class="p-4 caja-biblio">
        <h4 class="titulo-biblio text-center mb-4">REGISTRO DE CATEGORÍAS</h4>
        <form method="POST">
            <div class="form-group">
                <label for="txt_nombre">Nombre de categoría:</label>
                <input type="text" class="form-control" id="txt_nombre" name="txt_nombre" required>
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