<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$id_tipo_sesion = isset($_SESSION['id_tipo']) ? (int)$_SESSION['id_tipo'] : 2;
$parametro_actual = $_POST['txt_parametro'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/estilo.css">
    <title>Préstamos</title>
</head>
<body>
<div class="container mt-5" style="max-width: 960px;">
    <div class="p-4 caja-biblio">
        <h4 class="titulo-biblio text-center mb-4">
            <?php echo ($id_tipo_sesion === 1) ? 'Buscador de Préstamos' : 'Mis Préstamos'; ?>
        </h4>

        <form method="POST" class="mb-4">
            <div class="form-group">
                <label for="txt_parametro">Buscar:</label>
                <input type="text" class="form-control" id="txt_parametro" name="txt_parametro"
                       value="<?php echo htmlspecialchars($parametro_actual); ?>" placeholder="Escribe para buscar...">
            </div>
            <button type="submit" name="btn_buscar" class="btn btn-oak mr-2 mb-2">Buscar</button>
            <a href="prestamo_abcControlador.php" class="btn btn-sage mr-2 mb-2">Nuevo Préstamo</a>
            <a href="menuControlador.php" class="btn btn-outline-secondary mb-2">Menú</a>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover tabla-biblio mb-0">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Usuario</th>
                        <th>Libro</th>
                        <th>Préstamo</th>
                        <th>Devolución</th>
                        <th>Estado</th>
                        <?php if ($id_tipo_sesion === 1): ?><th>Acción</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($datos_prestamos)): ?>
                        <?php foreach ($datos_prestamos as $fila): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fila['id_prestamo']); ?></td>
                                <td><?php echo htmlspecialchars($fila['usuario']); ?></td>
                                <td><?php echo htmlspecialchars($fila['libro']); ?></td>
                                <td><?php echo htmlspecialchars($fila['fecha_prestamo']); ?></td>
                                <td><?php echo htmlspecialchars($fila['fecha_devolucion']); ?></td>
                                <td><?php echo htmlspecialchars($fila['estado']); ?></td>
                                <?php if ($id_tipo_sesion === 1): ?>
                                    <td>
                                        <a href="prestamo_modificarControlador.php?id=<?php echo urlencode($fila['id_prestamo']); ?>"
                                           class="btn btn-amber btn-sm">Modificar / Eliminar</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?php echo ($id_tipo_sesion === 1) ? 7 : 6; ?>" class="text-center text-muted py-3">
                                No hay préstamos para mostrar.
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