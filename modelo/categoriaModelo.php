<?php
    class categoriaModelo{
        private $link;
        private $categorias;
        public function __construct(){
            $this->link = Conectar::conexion();
            $this->categorias = array();
        }

        public function get_categorias(){
            if(isset($_POST["txt_parametro"])){
                $parametro = $this->link->real_escape_string($_POST["txt_parametro"]);
                $sql = "SELECT id_categoria, nombre, descripcion 
                        FROM categorias 
                        WHERE CONCAT(nombre, ' ', descripcion) LIKE '%$parametro%' 
                        ORDER BY nombre ASC";
            }else{
                $sql = "SELECT id_categoria, nombre, descripcion 
                        FROM categorias 
                        ORDER BY nombre ASC";
            }

            $resultado = $this->link->query($sql);
            if($resultado){
                while($row = $resultado->fetch_assoc()){
                    $this->categorias[] = $row;
                }
            }
            return $this->categorias;
        }
    }
?>