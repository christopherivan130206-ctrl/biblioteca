<?php
    class menuModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function campo($sql, $campo){
            $bd = new bd();
            return $bd->recuperarCampo($sql, $campo);
        }   
    }        
?>