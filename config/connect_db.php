<?php
    class conectar{
        public static function conexion(){
            $servidor = "localhost";
            $usuario = "root";
            $password = "";
            $bd = "biblioteca";
            $link = new MySQLi($servidor, $usuario, $password, $bd);
            $link->set_charset("utf8mb4");

            if(mysqli_connect_errno()==true){
                echo "Conexion fallida: ".mysqli_connect_error();
            }
            return $link;
        }
    }
?>