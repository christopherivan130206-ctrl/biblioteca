<?php
require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../config/BD.php';

class LoginModelo {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    private function consultaBase() {
        $usuario = $this->db->real_escape_string($_POST['txt_usuario']);
        $password = $this->db->real_escape_string($_POST['txt_contraseña']);
        return "SELECT * FROM usuarios WHERE email='$usuario' AND password='$password'";
    }

    public function validar_usuarios() {
        $bd = new bd();
        return $bd->contarCampo($this->consultaBase());
    }

    public function recuperar_usuarios() {
        $bd = new bd();
        return $bd->recuperarCampo($this->consultaBase(), 'id_usuario');
    }

    public function recuperar_tipo_usuario() {
        $bd = new bd();
        return $bd->recuperarCampo($this->consultaBase(), 'id_tipo');
    }
}
?>