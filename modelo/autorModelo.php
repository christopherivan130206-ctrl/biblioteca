<?php
    class autorModelo{
        private $link;
        private $autores;
        public function __construct(){
            $this->link = Conectar::conexion();
            $this->autores = array();
        }

        public function get_autores(){
            if(isset($_POST["txt_parametro"])){
                $parametro = $this->link->real_escape_string($_POST["txt_parametro"]);
                $sql = "SELECT id_autor, nombres, apellidos, nacionalidad 
                        FROM autores 
                        WHERE CONCAT(nombres, ' ', apellidos, ' ', nacionalidad) LIKE '%$parametro%' 
                        ORDER BY apellidos, nombres ASC";
            }else{
                $sql = "SELECT id_autor, nombres, apellidos, nacionalidad 
                        FROM autores 
                        ORDER BY apellidos, nombres ASC";
            }

            $resultado = $this->link->query($sql);
            if($resultado){
                while($row = $resultado->fetch_assoc()){
                    $this->autores[] = $row;
                }
            }
            return $this->autores;
        }
    }
?>