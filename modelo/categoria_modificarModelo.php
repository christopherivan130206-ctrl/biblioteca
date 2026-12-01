<?php
    class categoria_modificarModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcCategoria($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }

        public function campo($id, $campo){
            $bd = new bd();
            $sql = "SELECT $campo AS valor FROM categorias WHERE id_categoria = '$id'";
            return $bd->recuperarCampo($sql, "valor");
        }
    }
?>