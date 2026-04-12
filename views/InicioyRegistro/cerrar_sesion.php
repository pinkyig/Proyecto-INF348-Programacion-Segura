<?php
session_start();
include('../InicioyRegistro/conexion.php');

//colocando como 0 la columda de descuento del usuario
$user = $_SESSION['user'];
$sql = "UPDATE usuarios SET descuento = 0 WHERE user = '$user'";
$resultado = mysqli_query($conexion, $sql);


session_unset();
session_destroy();

header("location: index_sesion.php");