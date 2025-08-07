<?php
require_once("Paciente.php");
$paciente = new Paciente ();
$paciente->nombre=$_POST["txt_nombre"];
$paciente->email=$_POST["txt_email"];
$paciente->telefono=$_POST["txt_telefono"];
$paciente->ident=$_POST["txt_ident"];
$paciente->nacimiento=$_POST["txt_nacimiento"];
$paciente-> verDatos();

?>