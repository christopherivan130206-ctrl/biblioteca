<?php
class prestamo_abcModelo{
    private $db;

    public function __construct(){
        $this->db = Conectar::conexion();
    }

    public function abcPrestamo($sql){
        $bd = new bd();
        return $bd->abc($sql);
    }

    public function llenar_combo_usuario(){
        $bd = new bd();
        $sql = "SELECT id_usuario, CONCAT(nombres, ' ', apellidos) AS nombre_completo FROM usuarios ORDER BY apellidos ASC";
        return $bd->combo($sql, "id_usuario", "nombre_completo", "");
    }

    public function llenar_combo_libro(){
        $bd = new bd();
        $sql = "SELECT id_libro, titulo FROM libros WHERE stock > 0 ORDER BY titulo ASC";
        return $bd->combo($sql, "id_libro", "titulo", "");
    }

    public function tienePrestamoActivo($id_usuario){
        $id_usuario = (int)$id_usuario;
        $sql = "SELECT COUNT(*) AS total FROM prestamos WHERE id_usuario = '$id_usuario' AND estado = 'Activo'";
        $res = $this->db->query($sql);
        if($res && $row = $res->fetch_assoc()){
            return ((int)$row['total'] >= 1);
        }
        return false;
    }

    public function obtenerStockLibro($id_libro){
        $id_libro = (int)$id_libro;
        $bd = new bd();
        $sql = "SELECT stock FROM libros WHERE id_libro = '$id_libro'";
        $valor = $bd->recuperarCampo($sql, "stock");
        return is_numeric($valor) ? (int)$valor : 0;
    }

    public function descontarStockLibro($id_libro){
        $id_libro = (int)$id_libro;
        $sql = "UPDATE libros SET stock = stock - 1 WHERE id_libro = '$id_libro' AND stock > 0";
        return $this->db->query($sql);
    }
}
?>