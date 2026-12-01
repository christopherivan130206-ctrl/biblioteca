<?php
    class RegistroModelo{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function existe_email($email){
            $bd = new bd();
            $email = $this->db->real_escape_string($email);
            $sql = "SELECT id_usuario FROM usuarios WHERE email='$email'";
            return $bd->contarCampo($sql);
        }

        public function registrar_usuario($nombres, $apellidos, $email, $password){
            $bd = new bd();
            $nombres = $this->db->real_escape_string($nombres);
            $apellidos = $this->db->real_escape_string($apellidos);
            $email = $this->db->real_escape_string($email);
            $password = $this->db->real_escape_string($password);

            $sql = "INSERT INTO usuarios (nombres, apellidos, id_tipo, email, password)
                    VALUES ('$nombres', '$apellidos', 3, '$email', '$password')";
            return $bd->abc($sql);
        }
    }
?>