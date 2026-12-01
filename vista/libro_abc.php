<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../framework/bootstrap-4.5.2-dist/css/bootstrap.min.css">
    <title>Registro de Libros</title>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 p-4 shadow-sm" style="background-color: #f8f9fa; border: 1px solid #ced4da;">
            <h5 class="mb-4 font-weight-bold text-dark text-center">REGISTRO DE LIBROS</h5>

            <form method="POST">
                <div class="row mb-3 align-items-center">
                    <label for="id" class="col-sm-3 col-form-label">Id:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="id" name="id" placeholder="Automático" readonly>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="isbn" class="col-sm-3 col-form-label">ISBN:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="isbn" name="isbn" pattern="[0-9\-]+" title="Solo números y guiones" placeholder="Ej. 978-0132350884" maxlength="20" required autofocus>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="titulo" class="col-sm-3 col-form-label">Título:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="100" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_autor" class="col-sm-3 col-form-label">Autor:</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="id_autor" name="id_autor" required>
                            <option value="">Seleccione un autor</option>
                            <?php
                                $libroModelo = new libro_abcModelo();
                                $libroModelo->llenar_combo_autor();
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="id_categoria" class="col-sm-3 col-form-label">Categoría:</label>
                    <div class="col-sm-9">
                        <select class="form-control" id="id_categoria" name="id_categoria" required>
                            <option value="">Seleccione una categoría</option>
                            <?php
                                $libroModelo->llenar_combo_categoria();
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="anio" class="col-sm-3 col-form-label">Año:</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" id="anio" name="anio" min="1500" max="2026" required>
                    </div>
                </div>

                <div class="row mb-3 align-items-center">
                    <label for="stock" class="col-sm-3 col-form-label">Stock:</label>
                    <div class="col-sm-9">
                        <input type="number" class="form-control" id="stock" name="stock" min="0" max="1000" required>
                    </div>
                </div>

                <div class="row mt-4 text-center">
                    <div class="col-sm-12">
                        <button name="btn_nuevo" type="submit" class="btn btn-primary mr-2">Guardar</button>
                        <button type="reset" class="btn btn-secondary mr-2">Limpiar</button>
                        <a href="buscador_libroControlador.php" class="btn btn-success mr-2">Buscar</a>
                        <a href="menuControlador.php" class="btn btn-dark">Menú</a>
                    </div>
                </div>
            </form>

            <?php
                if(isset($_POST['btn_nuevo'])){
                    $isbn = $_POST['isbn'];
                    $titulo = $_POST['titulo'];
                    $id_autor = $_POST['id_autor'];
                    $id_categoria = $_POST['id_categoria'];
                    $anio = $_POST['anio'];
                    $stock = $_POST['stock'];

                    $sql = "INSERT INTO libros (isbn, titulo, id_autor, id_categoria, anio, stock)
                            VALUES ('$isbn', '$titulo', '$id_autor', '$id_categoria', '$anio', '$stock')";
                    $libroModelo = new libro_abcModelo();
                    $libroModelo->abcLibro($sql);
                }
            ?>
        </div>
    </div>
</div>
</body>
</html>