<?php
    class autor_modificarModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcAutor($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }

        public function campo($id, $campo){
            $bd = new bd();
            $sql = "SELECT $campo AS valor FROM autores WHERE id_autor = '$id'";
            return $bd->recuperarCampo($sql, "valor");
        }
    }
?>