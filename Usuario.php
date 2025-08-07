<?php
class Usuario {
    public $nombre;
    public $email;
    public $telefono;

public function verDatos (){
    echo"Datos del Usuario: ";
    echo" <br> nombre:". $this->nombre;
    echo" <br> email:". $this->email;
    echo" <br> telefono:" .$this->telefono;



}

}
?>