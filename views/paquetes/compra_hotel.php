<?php

echo "precio del hotel: ".$_POST['precio_hotel']."<br>";
echo "id del hotel: ".$_POST['id_hotel']."<br>";
echo "username: ".$_POST['username']."<br>";
echo "cantidad de compra: ".$_POST['cantidad']."<br>";


//ingresando compra a la bdd de compra de compra de hotel
include("../InicioyRegistro/conexion.php");
$precio_hotel = $_POST['precio_hotel'];
$id_hotel = $_POST['id_hotel'];
$username = $_POST['username'];
$noches = $_POST['cantidad'];
$total = $precio_hotel * $noches;


$query = "INSERT INTO compras_hotel (username ,id_hotel,fecha_comprah, 	cant_noches, 	precio_totalh) VALUES ('$username', '$id_hotel', NOW(), '$noches', '$total')";
$resultado = mysqli_query($conexion, $query);

//restando la cantidad de noche compradas a la cantidad de noches disponibles en la bdd de hoteles
// $query2 = "UPDATE hotel SET Rooms_dispo = Rooms_dispo - 1 WHERE Id_hotel = '$id_hotel'";
// $resultado2 = mysqli_query($conexion, $query2);


if ($resultado) {
    header("Location: ../Home/home.php");
}