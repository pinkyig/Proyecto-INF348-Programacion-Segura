<?php

echo "precio del paquete: ".$_POST['precio_paquete']."<br>";
echo "id del paquete: ".$_POST['id_paquete']."<br>";
echo "username: ".$_POST['username']."<br>";
echo "cantidad de compra: ".$_POST['cantidad']."<br>";


//ingresando compra a la bdd de compra de paquetes
include("../InicioyRegistro/conexion.php");
$precio_paquete = $_POST['precio_paquete'];
$id_paquete = $_POST['id_paquete'];
$username = $_POST['username'];
$cantidad = $_POST['cantidad'];
$total = $precio_paquete * $cantidad;

$query = "INSERT INTO compras_paq (username, id_paquete, fecha_compra, cant_paquetes, precio_total ) VALUES ('$username', '$id_paquete', NOW(), '$cantidad', '$total')";
$resultado = mysqli_query($conexion, $query);

//restando la cantidad de paquetes comprados a la bdd de paquetes
$query2 = "UPDATE paquetes SET Paquetes_dispo = Paquetes_dispo - '$cantidad' WHERE Id_paquete = '$id_paquete'";
$resultado2 = mysqli_query($conexion, $query2);

if ($resultado2) {
    header("Location: ../Home/home.php");
}

