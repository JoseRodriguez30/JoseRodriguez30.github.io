<?php
    class Citas {
        public $fecha;
        public $hora;
        public $estado;
        public $colegiado;
        public $paciente;

        public function verDatos(){
            echo"Datos del Usuario: ";
            echo" <br> fecha:". $this->fecha;
            echo" <br> hora:". $this->hora;
            echo" <br> estado:" .$this->estado;
            echo" <br> colegiado:" .$this->colegiado;
            echo" <br> paciente:" .$this->paciente;
        }

    }
?>