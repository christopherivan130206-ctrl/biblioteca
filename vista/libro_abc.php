<?php
$modelo = new libro_abcModelo();
$mensaje = "";
if (isset($_POST['btn_nuevo'])) {
    $db = Conectar::conexion();
    $isbn         = $db->real_escape_string($_POST['txt_isbn']);
    $titulo       = $db->real_escape_string($_POST['txt_titulo']);
    $anio         = (int)$_POST['txt_anio'];
    $stock        = (int)$_POST['txt_stock'];
    $id_categoria = (int)$_POST['id_categoria'];
    $id_autor     = (int)$_POST['id_autor'];
    $descripcion  = $db->real_escape_string($_POST['txt_descripcion'] ?? '');
    ob_start();
    $modelo->abcLibro("INSERT INTO libros (isbn, titulo, anio, stock, id_categoria, id_autor, descripcion) VALUES ('$isbn', '$titulo', '$anio', '$stock', '$id_categoria', '$id_autor', '$descripcion')");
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
    <title>Registro de Libros</title>
</head>
<body>
<div class="container mt-5 mb-5" style="max-width: 640px;">
    <div class="p-4 caja-biblio">
        <h4 class="titulo-biblio text-center mb-4">REGISTRO DE LIBROS</h4>
        <form method="POST">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="txt_isbn">ISBN:</label>
                    <input type="text" class="form-control" id="txt_isbn" name="txt_isbn" required>
                </div>
                <div class="form-group col-md-8">
                    <label for="txt_titulo">Título:</label>
                    <input type="text" class="form-control" id="txt_titulo" name="txt_titulo" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="id_categoria">Categoría:</label>
                    <select class="form-control" id="id_categoria" name="id_categoria" required>
                        <option value="">Seleccione...</option>
                        <?php if (method_exists($modelo, 'llenar_combo_categoria')) $modelo->llenar_combo_categoria(); ?>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="id_autor">Autor:</label>
                    <select class="form-control" id="id_autor" name="id_autor" required>
                        <option value="">Seleccione...</option>
                        <?php if (method_exists($modelo, 'llenar_combo_autor')) $modelo->llenar_combo_autor(); ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="txt_anio">Año:</label>
                    <input type="number" class="form-control" id="txt_anio" name="txt_anio" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="txt_stock">Stock:</label>
                    <input type="number" class="form-control" id="txt_stock" name="txt_stock" min="0" required>
                </div>
            </div>
            <div class="form-group">
                <label for="txt_descripcion">Descripción:</label>
                <textarea class="form-control" id="txt_descripcion" name="txt_descripcion" rows="2"></textarea>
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