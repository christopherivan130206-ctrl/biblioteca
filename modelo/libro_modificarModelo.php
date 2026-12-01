<?php
    class libro_modificarModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcLibro($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }

        public function llenar_combo_autor($id_actual){
            $bd = new bd();
            $sql = "SELECT id_autor, CONCAT(nombres, ' ', apellidos) AS nombre_completo FROM autores ORDER BY apellidos ASC";
            return $bd->combo($sql, "id_autor", "nombre_completo", $id_actual);
        }

        public function llenar_combo_categoria($id_actual){
            $bd = new bd();
            $sql = "SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC";
            return $bd->combo($sql, "id_categoria", "nombre", $id_actual);
        }

        public function campo($id, $campo){
            $bd = new bd();
            $sql = "SELECT $campo AS valor FROM libros WHERE id_libro = '$id'";
            return $bd->recuperarCampo($sql, "valor");
        }
    }
?>