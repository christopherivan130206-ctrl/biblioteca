<?php
    class prestamoModelo{
        private $link;
        private $prestamos;
        public function __construct(){
            $this->link = Conectar::conexion();
            $this->prestamos = array();
        }

        public function get_prestamos(){
            if(isset($_POST["txt_parametro"])){
                $parametro = $this->link->real_escape_string($_POST["txt_parametro"]);
                $sql = "SELECT prestamos.id_prestamo, 
                        CONCAT(usuarios.nombres, ' ', usuarios.apellidos) AS usuario, 
                        libros.titulo AS libro, prestamos.fecha_prestamo, 
                        prestamos.fecha_devolucion, prestamos.estado 
                        FROM prestamos, usuarios, libros 
                        WHERE prestamos.id_usuario = usuarios.id_usuario 
                        AND prestamos.id_libro = libros.id_libro 
                        AND CONCAT(usuarios.nombres, ' ', usuarios.apellidos, ' ', libros.titulo, ' ', prestamos.estado) LIKE '%$parametro%' 
                        ORDER BY prestamos.fecha_prestamo DESC";
            }else{
                $sql = "SELECT prestamos.id_prestamo, 
                        CONCAT(usuarios.nombres, ' ', usuarios.apellidos) AS usuario, 
                        libros.titulo AS libro, prestamos.fecha_prestamo, 
                        prestamos.fecha_devolucion, prestamos.estado 
                        FROM prestamos, usuarios, libros 
                        WHERE prestamos.id_usuario = usuarios.id_usuario 
                        AND prestamos.id_libro = libros.id_libro 
                        ORDER BY prestamos.fecha_prestamo DESC";
            }

            $resultado = $this->link->query($sql);
            if($resultado){
                while($row = $resultado->fetch_assoc()){
                    $this->prestamos[] = $row;
                }
            }
            return $this->prestamos;
        }
    }
?>