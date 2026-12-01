<?php
    class prestamo_abcModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcPrestamo($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }

        public function llenar_combo_usuario(){
            $bd = new bd();
            $sql = "SELECT id_usuario, CONCAT(nombres, ' ', apellidos) AS nombre_completo FROM usuarios ORDER BY apellidos ASC";
            return $bd->combo($sql, "id_usuario", "nombre_completo", "");
        }

        public function llenar_combo_libro(){
            $bd = new bd();
            $sql = "SELECT id_libro, titulo FROM libros ORDER BY titulo ASC";
            return $bd->combo($sql, "id_libro", "titulo", "");
        }
    }
?>