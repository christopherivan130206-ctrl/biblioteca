<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Menú - Biblioteca</title>
</head>
<body>
    <div class="container mt-5 p-4 shadow-sm" style="background-color: #f4f7fb; border: 1px solid #91a5da;">
        <div class="row">
            <div class="col-md-12 text-center">
                <h3 class="font-weight-bold">MENÚ PRINCIPAL - SISTEMA BIBLIOTECA</h3>
            </div>
        </div>
        <hr>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'acceso_denegado'): ?>
            <div class="alert alert-warning text-center" role="alert">
                No tienes permisos de administrador para acceder a esa sección.
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-12 text-center">
                <p class="mb-1"><b>Usuario activo:</b> <?php echo htmlspecialchars($nombre . " " . $apellido); ?></p>
                <p><b>Tipo:</b> <?php echo htmlspecialchars($tipo); ?></p>
            </div>
        </div>

        <div class="row text-center">
            <?php if ($id_tipo === 1): ?>
                <div class="col-md-4 mb-3">
                    <a class="btn btn-primary btn-block py-3" href="usuario_abcControlador.php">1. Usuarios</a>
                </div>
                <div class="col-md-4 mb-3">
                    <a class="btn btn-primary btn-block py-3" href="categoria_abcControlador.php">2. Categorías</a>
                </div>
                <div class="col-md-4 mb-3">
                    <a class="btn btn-primary btn-block py-3" href="autor_abcControlador.php">3. Autores</a>
                </div>
                <div class="col-md-6 mb-3">
                    <a class="btn btn-primary btn-block py-3" href="libro_abcControlador.php">4. Libros</a>
                </div>
                <div class="col-md-6 mb-3">
                    <a class="btn btn-primary btn-block py-3" href="prestamo_abcControlador.php">5. Préstamos</a>
                </div>
            <?php else: ?>
                <div class="col-md-6 mb-3">
                    <a class="btn btn-primary btn-block py-3" href="buscador_libroControlador.php">Consultar Catálogo de Libros</a>
                </div>
                <div class="col-md-6 mb-3">
                    <a class="btn btn-info btn-block py-3" href="buscador_prestamoControlador.php">Mis Préstamos</a>
                </div>
            <?php endif; ?>
        </div>

        <hr>
        <div class="row">
            <div class="col-md-12 text-center">
                <a class="btn btn-danger px-4" href="loginControlador.php?logout=1">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</body>
</html>