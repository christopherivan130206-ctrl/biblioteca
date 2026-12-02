<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vista/estilo.css">
    <title>Menú - Biblioteca</title>
</head>
<body>
<div class="container mt-5" style="max-width: 760px;">
    <div class="p-4 caja-biblio">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h4 class="titulo-biblio m-0">MENÚ PRINCIPAL</h4>
            <a href="inicio.php" class="btn btn-sm btn-outline-secondary">Inicio</a>
        </div>
        <hr>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'acceso_denegado'): ?>
            <div class="alert alert-warning text-center">No tienes permisos para acceder a esa sección.</div>
        <?php endif; ?>

        <div class="text-center mb-4">
            <p class="mb-1"><strong>Usuario:</strong> <?php echo htmlspecialchars($nombre . " " . $apellido); ?></p>
            <span class="badge p-2" style="background-color: #8E9680; color: #FFFDF9;">
                <?php echo htmlspecialchars($tipo); ?>
            </span>
        </div>

        <div class="row text-center">
            <?php if ($id_tipo === 1): ?>
                <div class="col-md-4 mb-3"><a class="btn btn-oak btn-block py-3" href="usuario_abcControlador.php">1. Usuarios</a></div>
                <div class="col-md-4 mb-3"><a class="btn btn-oak btn-block py-3" href="categoria_abcControlador.php">2. Categorías</a></div>
                <div class="col-md-4 mb-3"><a class="btn btn-oak btn-block py-3" href="autor_abcControlador.php">3. Autores</a></div>
                <div class="col-md-6 mb-3"><a class="btn btn-sage btn-block py-3" href="libro_abcControlador.php">4. Libros</a></div>
                <div class="col-md-6 mb-3"><a class="btn btn-amber btn-block py-3" href="prestamo_abcControlador.php">5. Préstamos</a></div>
            <?php else: ?>
                <div class="col-md-6 mb-3"><a class="btn btn-oak btn-block py-3" href="buscador_libroControlador.php">Consultar Catálogo</a></div>
                <div class="col-md-6 mb-3"><a class="btn btn-sage btn-block py-3" href="buscador_prestamoControlador.php">Mis Préstamos</a></div>
            <?php endif; ?>
        </div>

        <hr>
        <div class="text-center">
            <a class="btn btn-mauve px-4" href="loginControlador.php?logout=1">Cerrar Sesión</a>
        </div>
    </div>
</div>
</body>
</html>