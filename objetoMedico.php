<?php
require_once("Medico.php");
$medico = new Medico ();
$medico->nombre=$_POST["txt_nombre"];
$medico->email=$_POST["txt_email"];
$medico->telefono=$_POST["txt_telefono"];
$medico->empleado=$_POST["txt_empleado"];
$medico->cargo=$_POST["txt_cargo"];
$medico->horario=$_POST["txt_horario"];
$medico->especialidad=$_POST["txt_especialidad"];
$medico->colegialo=$_POST["txt_colegialo"];
$medico-> verDatos();



?>