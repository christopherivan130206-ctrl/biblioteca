<?php
    class autor_abcModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcAutor($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }
    }
?>