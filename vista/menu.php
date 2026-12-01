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

        <?php
            $id_usuario = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : 1;
            $sql = "SELECT usuarios.id_usuario, usuarios.nombres, usuarios.apellidos, 
                    usuarios.id_tipo, tipo.tipo
                    FROM usuarios, tipo 
                    WHERE usuarios.id_tipo = tipo.id_tipo 
                    AND usuarios.id_usuario='$id_usuario'";

            $sacarCampo = new menuModelo();
            $nombre = $sacarCampo->campo($sql, 'nombres'); 
            $apellido = $sacarCampo->campo($sql, 'apellidos'); 
            $tipo = $sacarCampo->campo($sql, 'tipo'); 
        ?>

        <div class="row mb-4">
            <div class="col-md-12 text-center">
                <p class="mb-1"><b>Usuario activo:</b> <?php echo $nombre . " " . $apellido; ?></p>
                <p><b>Tipo:</b> <?php echo $tipo; ?></p>
            </div>
        </div>

        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <a class="btn btn-primary btn-block py-3" href="usuario_abcControlador.php?id_usuario=<?php echo $id_usuario; ?>">1. Usuarios</a>
            </div>
            <div class="col-md-4 mb-3">
                <a class="btn btn-primary btn-block py-3" href="categoria_abcControlador.php?id_usuario=<?php echo $id_usuario; ?>">2. Categorías</a>
            </div>
            <div class="col-md-4 mb-3">
                <a class="btn btn-primary btn-block py-3" href="autor_abcControlador.php?id_usuario=<?php echo $id_usuario; ?>">3. Autores</a>
            </div>
            <div class="col-md-6 mb-3">
                <a class="btn btn-primary btn-block py-3" href="libro_abcControlador.php?id_usuario=<?php echo $id_usuario; ?>">4. Libros</a>
            </div>
            <div class="col-md-6 mb-3">
                <a class="btn btn-primary btn-block py-3" href="prestamo_abcControlador.php?id_usuario=<?php echo $id_usuario; ?>">5. Préstamos</a>
            </div>
        </div>

        <hr>
        <div class="row">
            <div class="col-md-12 text-center">
                <a class="btn btn-danger px-4" href="loginControlador.php">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</body>
</html>