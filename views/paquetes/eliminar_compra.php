<?php 
include("../InicioyRegistro/conexion.php");
session_start();
//obtener el id del paquete
$name = $_GET['id'];
echo "nombre de la eliminacion: ".$name;

//Eliminado de carrtto  caso paquetes
$query = "SELECT * FROM paquetes WHERE Paquete_name = '$name'";
$result = mysqli_query($conexion, $query);
$row = mysqli_fetch_array($result);
if (mysqli_num_rows($result) > 0) {

    //obteniendo la cantidad de paquetes
    $query2 = "SELECT * FROM compras_paq WHERE id_paquete = ".$row['Id_paquete'];
    $result2 = mysqli_query($conexion, $query2);
    $row2 = mysqli_fetch_array($result2);


    //Eliminado paquete de compras
    $query3 = "DELETE FROM compras_paq WHERE id_paquete = ".$row['Id_paquete'] and "username = ".$_SESSION['username'];
    $result3 = mysqli_query($conexion, $query3);

    //restaurando la cantidad de paquetes
    $cantidad_devuelta = $row2['cant_paquetes'];
    $query4 = "UPDATE paquetes SET Paquetes_dispo = Paquetes_dispo + $cantidad_devuelta WHERE Id_paquete = ".$row['Id_paquete'];
    $result4 = mysqli_query($conexion, $query4);





    
    if($result4){
        header("Location: ../Carrito/carro.php");
    }


    echo "eliminado un paquete";
}else{
    //Eliminado de carrtto  caso hoteles
    $query = "SELECT * FROM hotel WHERE Hotel_name = '$name'";
    $result = mysqli_query($conexion, $query);
    $row = mysqli_fetch_array($result);
    if (mysqli_num_rows($result) > 0) {


        //Eliminado hotel de compras
        $query3 = "DELETE FROM compras_hotel WHERE id_hotel = ".$row['Id_hotel'] and "username = ".$_SESSION['username'];
        $result3 = mysqli_query($conexion, $query3);

        

        //restaurando la habitacion
        $query4 = "UPDATE hotel SET Rooms_dispo = Rooms_dispo + 1 WHERE Id_hotel = ".$row['Id_hotel'];
        $result4 = mysqli_query($conexion, $query4);
        if($result4){
            header("Location: ../Carrito/carro.php");
        }
    }

}




?>