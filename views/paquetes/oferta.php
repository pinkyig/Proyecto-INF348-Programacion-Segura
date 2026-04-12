<?php
session_start();
include('../InicioyRegistro/conexion.php');


//cambiando el atrbuto de oberta a 1 en usuaios
$sql = "UPDATE usuarios SET descuento = 1 WHERE user = '".$_SESSION['user']."'";
$resultado = mysqli_query($conexion, $sql);

if($resultado){
    header('Location: ../../views/Home/home.php');

 
}

?>