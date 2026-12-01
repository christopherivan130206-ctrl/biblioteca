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
                <input class="form-control" type="text" name="txt_parametro" placeholder="Escribe para buscar..." autofocus>
            </div>
        </div>

        <div class="row mt-3 mb-3">
            <div class="col-md-12">
                <button class="btn btn-primary mr-2" name="btn_buscar" type="submit" style="width:150px;">Buscar</button>
                <a href="libro_abcControlador.php" class="btn btn-success mr-2">Nuevo Libro</a>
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
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    foreach($data["libros"] as $dato){
                        $id_libro = $dato["id_libro"];
                        echo "<tr>
                                <td>{$id_libro}</td>
                                <td>{$dato['isbn']}</td>
                                <td>{$dato['titulo']}</td>
                                <td>{$dato['autor']}</td>
                                <td>{$dato['categoria']}</td>
                                <td>{$dato['anio']}</td>
                                <td>{$dato['stock']}</td>
                                <td><a class='btn btn-warning btn-sm' href='libro_modificarControlador.php?id={$id_libro}'>Modificar / Eliminar</a></td>
                            </tr>";
                    }
                ?>
                </tbody>
            </table>
        </div>
    </form>
</div>
</body>
</html>