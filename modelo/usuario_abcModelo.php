<?php
    class usuario_abcModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcUsuario($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }  
        
        public function llenar_combo_tipo(){
            $bd = new bd();
            $sql = "SELECT * FROM tipo";
            return $bd->combo($sql, "id_tipo", "tipo", "");
        }
    }        
?>