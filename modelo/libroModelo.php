<?php
class libroModelo {
    private $link;
    private $libros;

    public function __construct() {
        $this->link = Conectar::conexion();
        $this->libros = array();
    }

    public function get_libros() {
        $this->libros = array();

        if (isset($_POST["txt_parametro"]) && trim($_POST["txt_parametro"]) !== "") {
            $parametro = $this->link->real_escape_string(trim($_POST["txt_parametro"]));
            $sql = "SELECT libros.id_libro, libros.isbn, libros.titulo,
                           CONCAT(COALESCE(autores.nombres, ''), ' ', COALESCE(autores.apellidos, '')) AS autor,
                           categorias.nombre AS categoria, libros.anio, libros.stock
                    FROM libros
                    INNER JOIN autores ON libros.id_autor = autores.id_autor
                    INNER JOIN categorias ON libros.id_categoria = categorias.id_categoria
                    WHERE CONCAT(
                        COALESCE(libros.isbn, ''), ' ',
                        COALESCE(libros.titulo, ''), ' ',
                        COALESCE(autores.nombres, ''), ' ',
                        COALESCE(autores.apellidos, ''), ' ',
                        COALESCE(categorias.nombre, '')
                    ) LIKE '%$parametro%'
                    ORDER BY libros.titulo ASC";
        } else {
            $sql = "SELECT libros.id_libro, libros.isbn, libros.titulo,
                           CONCAT(COALESCE(autores.nombres, ''), ' ', COALESCE(autores.apellidos, '')) AS autor,
                           categorias.nombre AS categoria, libros.anio, libros.stock
                    FROM libros
                    INNER JOIN autores ON libros.id_autor = autores.id_autor
                    INNER JOIN categorias ON libros.id_categoria = categorias.id_categoria
                    ORDER BY libros.titulo ASC";
        }

        $resultado = $this->link->query($sql);
        if (!$resultado) {
            die("Error en consulta de libros: " . $this->link->error);
        }

        while ($row = $resultado->fetch_assoc()) {
            $this->libros[] = $row;
        }

        return $this->libros;
    }
}
?>