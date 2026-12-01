<?php
    class usuario_modificarModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function abcUsuario($sql){
            $bd = new bd();
            return $bd->abc($sql);
        }  
        
        public function llenar_combo_tipo($id_actual){
            $bd = new bd();
            $sql = "SELECT * FROM tipo";
            return $bd->combo($sql, "id_tipo", "tipo", $id_actual);
        }

        public function campo($id, $campo){
            $bd = new bd();
            $sql = "SELECT $campo AS valor FROM usuarios, tipo 
            WHERE id_usuario = '$id' 
            AND usuarios.id_tipo = tipo.id_tipo";
            return $bd->recuperarCampo($sql, "valor");
        }         
    }        
?>