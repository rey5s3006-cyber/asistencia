<?php
include("conexion.php");

$fecha = $_POST['fecha'];
$entrada = $_POST['entrada'];
$salida = $_POST['salida'];

$dia = date("l", strtotime($fecha));

$horaEntrada = strtotime($entrada);
$horaSalida = strtotime($salida);

$minutos = ($horaSalida - $horaEntrada) / 60;

$consulta = "INSERT INTO registros (fecha, dia, entrada, salida, horas_trabajadas)
VALUES ('$fecha', '$dia', '$entrada', '$salida', $minutos)";

$conexion->query($consulta);

header("Location: index.php");
?>
