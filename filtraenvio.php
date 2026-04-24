<?php

if(isset($_POST['submit']))
{
	$nombre=$_POST['name'];
	$year=$_POST['correo'];
	$email=$_POST['sexo'];
	$mensaje=$_POST['mensaje'];


echo $nombre . '<br />'.$email .'<br />'. $mensaje;
}
?>