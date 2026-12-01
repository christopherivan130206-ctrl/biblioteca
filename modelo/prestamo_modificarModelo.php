<?php
    class prestamo_modificarModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcPrestamo($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }

        public function llenar_combo_usuario($id_actual){
            $bd = new bd();
            $sql = "SELECT id_usuario, CONCAT(nombres, ' ', apellidos) AS nombre_completo FROM usuarios ORDER BY apellidos ASC";
            return $bd->combo($sql, "id_usuario", "nombre_completo", $id_actual);
        }

        public function llenar_combo_libro($id_actual){
            $bd = new bd();
            $sql = "SELECT id_libro, titulo FROM libros ORDER BY titulo ASC";
            return $bd->combo($sql, "id_libro", "titulo", $id_actual);
        }

        public function campo($id, $campo){
            $bd = new bd();
            $sql = "SELECT $campo AS valor FROM prestamos WHERE id_prestamo = '$id'";
            return $bd->recuperarCampo($sql, "valor");
        }
    }
?>