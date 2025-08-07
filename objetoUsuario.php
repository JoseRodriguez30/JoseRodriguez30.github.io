<?php
require_once ("Usuario.php");
$usuario = new Usuario ();
$usuario->nombre=$_POST["txt_nombre"];
$usuario->email=$_POST["txt_email"];
$usuario->telefono=$_POST["txt_telefono"];
$usuario->verDatos();
?>