<?php
require_once("Citas.php");
$citas = new Citas ();
$citas->fecha=$_POST["txt_fecha"];
$citas->hora=$_POST["txt_hora"];
$citas->estado=$_POST["txt_estado"];
$citas->colegiado=$_POST["txt_colegiado"];
$citas->paciente=$_POST["txt_paciente"];
$citas->verDatos();
?>