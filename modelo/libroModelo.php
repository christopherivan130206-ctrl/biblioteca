<?php
    class libroModelo{
        private $link;
        private $libros;
        public function __construct(){
            $this->link = Conectar::conexion();
            $this->libros = array();
        }

        public function get_libros(){
            if(isset($_POST["txt_parametro"])){
                $parametro = $this->link->real_escape_string($_POST["txt_parametro"]);
                $sql = "SELECT libros.id_libro, libros.isbn, libros.titulo, 
                        CONCAT(autores.nombres, ' ', autores.apellidos) AS autor, 
                        categorias.nombre AS categoria, libros.anio, libros.stock 
                        FROM libros, autores, categorias 
                        WHERE libros.id_autor = autores.id_autor 
                        AND libros.id_categoria = categorias.id_categoria 
                        AND CONCAT(libros.isbn, ' ', libros.titulo, ' ', autores.nombres, ' ', autores.apellidos, ' ', categorias.nombre) LIKE '%$parametro%' 
                        ORDER BY libros.titulo ASC";
            }else{
                $sql = "SELECT libros.id_libro, libros.isbn, libros.titulo, 
                        CONCAT(autores.nombres, ' ', autores.apellidos) AS autor, 
                        categorias.nombre AS categoria, libros.anio, libros.stock 
                        FROM libros, autores, categorias 
                        WHERE libros.id_autor = autores.id_autor 
                        AND libros.id_categoria = categorias.id_categoria 
                        ORDER BY libros.titulo ASC";
            }

            $resultado = $this->link->query($sql);
            if($resultado){
                while($row = $resultado->fetch_assoc()){
                    $this->libros[] = $row;
                }
            }
            return $this->libros;
        }
    }
?>