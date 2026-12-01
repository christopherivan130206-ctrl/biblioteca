<?php
$libros = (isset($data["libros"]) && is_array($data["libros"])) ? $data["libros"] : [];
$esAdmin = isset($esAdmin) ? (bool)$esAdmin : false;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Libros</title>
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
    <form method="POST">
        <div class="row">
            <div class="col-md-12 text-center">
                <h3 class="font-weight-bold">Buscador de Libros</h3>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <label>Parámetro (ISBN, título, autor o categoría):</label>
                <input class="form-control" type="text" name="txt_parametro" placeholder="Escribe para buscar..." value="<?php echo isset($_POST['txt_parametro']) ? htmlspecialchars($_POST['txt_parametro']) : ''; ?>" autofocus>
            </div>
        </div>

        <div class="row mt-3 mb-3">
            <div class="col-md-12">
                <button class="btn btn-primary mr-2" name="btn_buscar" type="submit" style="width:150px;">Buscar</button>
                <?php if ($esAdmin): ?>
                    <a href="libro_abcControlador.php" class="btn btn-success mr-2">Nuevo Libro</a>
                <?php endif; ?>
                <a href="menuControlador.php" class="btn btn-dark">Menú</a>
            </div>
        </div>

        <div class="table-responsive" style="max-height:320px; overflow-y:auto;">
            <table class="table table-bordered table-striped table-sm text-center">
                <thead style="background-color:#5165ff; color:#fff;">
                    <tr>
                        <th>Id</th>
                        <th>ISBN</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Categoría</th>
                        <th>Año</th>
                        <th>Stock</th>
                        <?php if ($esAdmin): ?>
                            <th>Acción</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($libros)): ?>
                    <?php foreach ($libros as $dato): ?>
                        <?php $id_libro = $dato["id_libro"] ?? ''; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($id_libro); ?></td>
                            <td><?php echo htmlspecialchars($dato['isbn'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($dato['titulo'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($dato['autor'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($dato['categoria'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($dato['anio'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($dato['stock'] ?? ''); ?></td>
                            <?php if ($esAdmin): ?>
                                <td>
                                    <a class="btn btn-warning btn-sm" href="libro_modificarControlador.php?id=<?php echo urlencode($id_libro); ?>">Modificar / Eliminar</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo $esAdmin ? '8' : '7'; ?>" class="text-muted py-3">
                            No hay libros registrados o que coincidan con la búsqueda.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </form>
</div>
</body>
</html>