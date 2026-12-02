<?php
require_once "../config/connect_db.php";
require_once "../config/BD.php";

$conexion = conectar::conexion();

$sqlDestacados = "SELECT l.id_libro, l.isbn, l.titulo, l.anio, l.stock, l.descripcion,
                         a.nombres AS autor_nombre, a.apellidos AS autor_apellido,
                         c.nombre AS categoria_nombre
                  FROM libros l
                  INNER JOIN autores a ON l.id_autor = a.id_autor
                  INNER JOIN categorias c ON l.id_categoria = c.id_categoria
                  WHERE l.destacado = 1
                  ORDER BY l.id_libro ASC
                  LIMIT 6";
$resDestacados = $conexion->query($sqlDestacados);

function obtenerPortada($titulo) {
    $nombreBase = mb_strtolower(trim($titulo), 'UTF-8');
    $candidatos = [
        "../img/" . $nombreBase . ".png",
        "../img/" . $nombreBase . ".jpg",
        "../img/" . str_replace(' ', '-', $nombreBase) . ".png",
        "../img/" . str_replace(' ', '-', $nombreBase) . ".jpg",
        "../img/default.png"
    ];
    foreach ($candidatos as $ruta) {
        if (file_exists($ruta)) {
            return $ruta;
        }
    }
    return "../img/" . $nombreBase . ".png";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.css">
    <title>Biblioteca Virtual - Inicio</title>
</head>
<body style="background-color: #faf7f2; color: #2b2623;">

    <div class="row border-bottom py-3 px-4 align-items-center m-0 bg-white">
        <div class="col-md-6">
            <h3 style="color: #5c3a21;" class="m-0 font-weight-bold">Biblioteca Virtual</h3>
        </div>
        <div class="col-md-6 text-right">
            <a href="../controlador/loginControlador.php" class="btn btn-outline-dark btn-sm mr-2">Acceder</a>
            <a href="../controlador/registroControlador.php" class="btn btn-dark btn-sm" style="background-color: #5c3a21; border-color: #5c3a21;">Registrarse</a>
        </div>
    </div>

    <div class="container mt-5" style="max-width: 980px;">

        <div class="row align-items-center mb-4">
            <div class="col-md-7 mb-4">
                <h1 style="color: #2b2623;" class="font-weight-bold mb-3">
                    Explora nuestro catálogo y solicita tus préstamos
                </h1>
                <p style="color: #5a524c; font-size: 1.05rem;">
                    Consulta los libros disponibles por categoría y autor, crea tu cuenta como lector para pedir préstamos o accede con tu cuenta de administrador para gestionar el catálogo.
                </p>
                <div class="mt-4">
                    <a href="../controlador/registroControlador.php" class="btn btn-dark mr-2" style="background-color: #5c3a21; border-color: #5c3a21;">Crear cuenta</a>
                    <a href="../controlador/loginControlador.php" class="btn btn-outline-secondary">Iniciar sesión</a>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="p-4 border rounded shadow-sm bg-white">
                    <h5 style="color: #5c3a21;" class="font-weight-bold mb-3">¿Cómo funciona?</h5>
                    <p class="mb-3"><strong>1. Explora libros</strong><br><small class="text-muted">Revisa títulos destacados, autores y disponibilidad.</small></p>
                    <p class="mb-3"><strong>2. Regístrate o entra</strong><br><small class="text-muted">Crea tu cuenta de usuario o inicia sesión.</small></p>
                    <p class="m-0"><strong>3. Pide tu préstamo</strong><br><small class="text-muted">Consulta tus préstamos activos desde tu menú.</small></p>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <h3 style="color: #2b2623;" class="font-weight-bold mb-3">Libros destacados</h3>
            <div class="row">
                <?php if ($resDestacados && $resDestacados->num_rows > 0): ?>
                    <?php while ($libro = $resDestacados->fetch_assoc()): ?>
                        <?php $portada = obtenerPortada($libro['titulo']); ?>
                        <div class="col-md-4 mb-4">
                            <div class="p-3 border rounded bg-white shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <img src="<?php echo htmlspecialchars($portada); ?>"
                                         class="img-fluid rounded mb-3"
                                         style="height: 180px; width: 100%; object-fit: cover;"
                                         alt="Portada de <?php echo htmlspecialchars($libro['titulo']); ?>">
                                    <span class="badge badge-secondary mb-2"><?php echo htmlspecialchars($libro['categoria_nombre']); ?></span>
                                    <h5 class="font-weight-bold" style="color: #2b2623;"><?php echo htmlspecialchars($libro['titulo']); ?></h5>
                                    <p class="text-muted mb-2" style="font-size: 0.9rem;">
                                        <?php echo htmlspecialchars($libro['autor_nombre'] . ' ' . $libro['autor_apellido']); ?> (<?php echo htmlspecialchars($libro['anio']); ?>)
                                    </p>
                                    <p style="font-size: 0.92rem; color: #4a433e;">
                                        <?php echo htmlspecialchars($libro['descripcion']); ?>
                                    </p>
                                </div>
                                <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Stock: <strong><?php echo (int)$libro['stock']; ?></strong></small>
                                    <a href="../controlador/loginControlador.php" class="btn btn-sm btn-outline-dark">Pedir préstamo</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="p-4 border rounded bg-white text-muted">
                            No hay libros destacados por mostrar en este momento.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <div class="row mt-5 m-0" style="background-color: #18181d; color: white;">
        <div class="col-md-6 p-4">
            Sistema de Biblioteca © 2026 Todos los derechos reservados.
        </div>
        <div class="col-md-6 text-right p-4">
            <a href="../controlador/loginControlador.php" class="text-light mr-3">Acceder</a>
            <a href="../controlador/registroControlador.php" class="text-light">Registrarse</a>
        </div>
    </div>

</body>
</html>