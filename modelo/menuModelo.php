<?php
require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../config/BD.php';

class menuModelo {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    public function campo($sql, $campo) {
        $bd = new bd();
        return $bd->recuperarCampo($sql, $campo);
    }

    public function obtenerUsuarioPorId($id_usuario) {
        $id_usuario = (int)$id_usuario;
        $sql = "SELECT usuarios.id_usuario, usuarios.nombres, usuarios.apellidos,
                       usuarios.id_tipo, tipo.tipo
                FROM usuarios
                INNER JOIN tipo ON usuarios.id_tipo = tipo.id_tipo
                WHERE usuarios.id_usuario = '$id_usuario'
                LIMIT 1";

        return [
            'id_usuario' => $this->campo($sql, 'id_usuario'),
            'nombres'    => $this->campo($sql, 'nombres'),
            'apellidos'  => $this->campo($sql, 'apellidos'),
            'id_tipo'    => (int)$this->campo($sql, 'id_tipo'),
            'tipo'       => $this->campo($sql, 'tipo'),
        ];
    }
}
?>