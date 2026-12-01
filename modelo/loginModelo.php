<?php
    class LoginModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function validar_usuarios(){
            $bd = new bd(); 
            $usuario = $this->db->real_escape_string($_POST['txt_usuario']);
            $password = $this->db->real_escape_string($_POST['txt_contraseña']);  
            $sql = "SELECT * FROM usuarios WHERE email='$usuario' AND password='$password'";
            return $bd->contarCampo($sql);
        }

        public function recuperar_usuarios(){
            $bd = new bd(); 
            $usuario = $this->db->real_escape_string($_POST['txt_usuario']);
            $password = $this->db->real_escape_string($_POST['txt_contraseña']);  
            $sql = "SELECT * FROM usuarios WHERE email='$usuario' AND password='$password'";
            return $bd->recuperarCampo($sql, 'id_usuario');
        }
    }        
?>