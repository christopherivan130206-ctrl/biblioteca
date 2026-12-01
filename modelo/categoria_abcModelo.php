<?php
    class categoria_abcModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcCategoria($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }
    }
?>