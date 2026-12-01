<?php
    class libro_abcModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcLibro($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }

        public function llenar_combo_autor(){
            $bd = new bd();
            $sql = "SELECT id_autor, CONCAT(nombres, ' ', apellidos) AS nombre_completo FROM autores ORDER BY apellidos ASC";
            return $bd->combo($sql, "id_autor", "nombre_completo", "");
        }

        public function llenar_combo_categoria(){
            $bd = new bd();
            $sql = "SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC";
            return $bd->combo($sql, "id_categoria", "nombre", "");
        }
    }
?>