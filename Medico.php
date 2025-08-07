<?php
require_once("Empleado.php");
class Medico extends Empleado {
    public $especialidad;
    public $colegialo;
    public function verDatos(){
        parent::verDatos();
        echo "<br> Datos de Medico";
        echo "<br> La Especialidad es: ";
        echo "<br> El número de Colegialo es: ";


    }
}
?>