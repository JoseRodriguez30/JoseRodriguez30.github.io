<?php
require_once ("Usuario.php");
class Empleado extends Usuario{
    
    public $empleado;
    public $cargo;
    public $horario;

    public function verDatos(){
        parent::verDatos();
        echo "<br> Datos del Empleado: ";
        echo "<br> Empleado: ". $this->empleado;
        echo "<br> No. Cargo: ". $this->cargo;
        echo "<br> Horarios: ". $this->horario;

    }
}
?>