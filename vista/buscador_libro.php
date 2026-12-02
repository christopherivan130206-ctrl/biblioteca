<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$id_tipo_sesion = isset($_SESSION['id_tipo']) ? (int)$_SESSION['id_tipo'] : 2;
$parametro_actual = isset($parametro_busqueda) ? $parametro_busqueda : ($_POST['txt_parametro'] ?? '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/estilo.css">
    <title>Catálogo de Libros</title>
</head>
<body>
<div class="container mt-5" style="max-width: 980px;">
    <div class="p-4 caja-biblio">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <h4 class="titulo-biblio m-0">CATÁLOGO DE LIBROS</h4>
            <a href="menuControlador.php" class="btn btn-sm btn-outline-secondary">Menú</a>
        </div>

        <form method="POST" class="mb-4">
            <div class="form-group">
                <label for="txt_parametro">Buscar por título, autor, categoría o ISBN:</label>
                <input type="text"
                       class="form-control"
                       id="txt_parametro"
                       name="txt_parametro"
                       value="<?php echo htmlspecialchars($parametro_actual); ?>"
                       placeholder="Ej. El Resplandor, Terror, Tolkien...">
            </div>
            <button type="submit" name="btn_buscar" class="btn btn-oak mr-2 mb-2">Buscar</button>
            <?php if ($id_tipo_sesion === 1): ?>
                <a href="libro_abcControlador.php" class="btn btn-sage mr-2 mb-2">Nuevo Libro</a>
            <?php else: ?>
                <a href="prestamo_abcControlador.php" class="btn btn-amber mr-2 mb-2">Solicitar Préstamo</a>
            <?php endif; ?>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover tabla-biblio mb-0">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Categoría</th>
                        <th>Año</th>
                        <th>Stock</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($libros)): ?>
                        <?php foreach ($libros as $libro): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($libro['titulo']); ?></strong>
                                    <?php if (!empty($libro['descripcion'])): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($libro['descripcion']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                                <td><?php echo htmlspecialchars($libro['categoria']); ?></td>
                                <td><?php echo htmlspecialchars($libro['anio']); ?></td>
                                <td><?php echo (int)$libro['stock']; ?></td>
                                <td>
                                    <?php if ((int)$libro['stock'] > 0): ?>
                                        <a href="prestamo_abcControlador.php?id_libro=<?php echo (int)$libro['id_libro']; ?>"
                                           class="btn btn-sage btn-sm">Pedir préstamo</a>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Sin stock</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                No se encontraron libros con ese criterio.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>