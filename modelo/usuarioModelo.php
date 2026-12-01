<?php
    class usuarioModelo{    
        private $link;
        private $usuarito;
        public function __construct(){
            $this->link = Conectar::conexion();
            $this->usuarito = array();
        }

        public function get_usuarios(){
            if(isset($_POST["txt_parametro"])){
                $parametro = $this->link->real_escape_string($_POST["txt_parametro"]);
                $sql = "SELECT usuarios.id_usuario, usuarios.nombres, 
                usuarios.apellidos, tipo.id_tipo, tipo.tipo, 
                usuarios.email, usuarios.password 
                FROM usuarios, tipo WHERE 
                usuarios.id_tipo = tipo.id_tipo AND 
                CONCAT(usuarios.nombres, ' ', usuarios.apellidos, ' ', tipo.tipo, ' ', usuarios.email) 
                LIKE '%$parametro%' 
                ORDER BY usuarios.apellidos, usuarios.nombres ASC";
            }else{
                $sql = "SELECT usuarios.id_usuario, usuarios.nombres, 
                usuarios.apellidos, tipo.id_tipo, tipo.tipo, 
                usuarios.email, usuarios.password 
                FROM usuarios, tipo WHERE 
                usuarios.id_tipo = tipo.id_tipo 
                ORDER BY usuarios.apellidos, usuarios.nombres ASC";
            }

            $resultado = $this->link->query($sql);
            if($resultado){
                while($row = $resultado->fetch_assoc()){
                    $this->usuarito[] = $row;       
                }
            }
            return $this->usuarito;
        }
    }
?>