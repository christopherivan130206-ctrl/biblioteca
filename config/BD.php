<?php
    class bd{
        private $db;
        public function __construct(){
            $this->db = Conectar::conexion();
        }

        public function contarCampo($sql){
            $valor = 0;
            $resultado = $this->db->query($sql);
            if($resultado && $resultado->num_rows > 0) {
                $valor = $valor + 1;
            } else {
                $valor = 0;
            }
            return $valor;
        }

        public function recuperarCampo($sql, $campo){
            $resultado = $this->db->query($sql);
            if($resultado && $resultado->num_rows > 0) {
                while($row = $resultado->fetch_assoc()) {
                    $valor = $row[$campo];
                }
            } else {
                $valor = "Vacio";
            }            
            return $valor;
        } 
        
        public function abc($sql){
            if($this->db->query($sql) === TRUE){
                echo "<div class='alert alert-success text-center mt-3'>Operación realizada correctamente</div>";
            }else{
                echo "<div class='alert alert-danger text-center mt-3'>Error: ".$this->db->error."</div>";
            }       
        }

        public function combo($sql, $id, $des, $No){
            $resultado = $this->db->query($sql);
            if($resultado && $resultado->num_rows > 0){
                while($row = $resultado->fetch_assoc()){
                    if($row[$id] == $No){
                        echo "<option value='".$row[$id]."' selected>".$row[$des]."</option>";
                    }else{
                        echo "<option value='".$row[$id]."'>".$row[$des]."</option>";
                    }
                }
            }
        }
    }
?>