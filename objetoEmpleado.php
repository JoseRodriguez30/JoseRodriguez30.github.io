<?php
require_once("Empleado.php");
$empleado = new Empleado ();
$empleado->nombre=$_POST["txt_nombre"];
$empleado->email=$_POST["txt_email"];
$empleado->telefono=$_POST["txt_telefono"];
$empleado->empleado=$_POST["txt_empleado"];
$empleado->cargo=$_POST["txt_cargo"];
$empleado->horario=$_POST["txt_horario"];
$empleado->verDatos();

?>