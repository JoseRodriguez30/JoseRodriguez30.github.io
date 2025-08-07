<?php
require_once ("Usuario.php");
class Paciente extends Usuario {
    public $ident;
     public $nacimiento;
     public function verDatos(){
        parent::verDatos();
        echo" <br> Datos Paciente";
        echo " <br> La identificacion es: ". $this->ident;
        echo" <br> La fecha de nacimiento es: ".$this->nacimiento;
     }
}

?>