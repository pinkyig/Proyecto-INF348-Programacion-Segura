<?php

// obeteniendo las calificaiones mediendte el post

// echo "Calidiacaion limpieza: ".$_POST['limpieza'];

// echo "Calidiacaion servicio: ".$_POST['servicio'];

// echo "Calidiacaion decoracion: ".$_POST['decoracion'];

// echo "Calidad camas: ".$_POST['calidad_camas'];

// echo "Comentario: ".$_POST['comentario'];



//caso en que la  Reseña sea  de paquete

include("../InicioyRegistro/conexion.php");
session_start();

$name= $_POST['name'];

$query = "SELECT * FROM paquetes WHERE Paquete_name = '$name'";
$result = mysqli_query($conexion, $query);
$row = mysqli_fetch_array($result);
if (mysqli_num_rows($result) > 0) {
    //si la cehckbox esta marcada mandar la califacion
    if(isset($_POST['flexCheckDefault']) && $_POST['flexCheckDefault'] == 'on') {

        //preguntado si ya existe una calificacion de ese usuario
        $query4 = "SELECT * FROM calificaciones_paquetes WHERE username = '".$_SESSION['user']."' AND id_paquete = '".$row['Id_paquete']."'";
        $result4 = mysqli_query($conexion, $query4);
        if(mysqli_num_rows($result4) > 0){
            //si ya existe una calificacion de ese usuario, actualizarla
            $query5 = "UPDATE calificaciones_paquetes SET calidad_hoteles = '".$_POST['calidad_hotel']."', transporte = '".$_POST['transporte']."', servicio = '".$_POST['servicio']."', relacion_precio_calidad = '".$_POST['calidad_precio']."' WHERE username = '".$_SESSION['user']."' AND id_paquete = '".$row['Id_paquete']."'";
            $result5 = mysqli_query($conexion, $query5);
            if($result5){
                header("Location: ../Home/home.php");
            }
        }else{
        //insertando calificaciones del paquete
        $query2 = "INSERT INTO calificaciones_paquetes (username, id_paquete ,calidad_hoteles,transporte, servicio ,relacion_precio_calidad) VALUES ('".$_SESSION['user']."','".$row['Id_paquete']."','".$_POST['calidad_hotel']."','".$_POST['transporte']."','".$_POST['servicio']."','".$_POST['calidad_precio']."')";
        $result2 = mysqli_query($conexion, $query2);
        if($result2){
            header("Location: ../Home/home.php");
        }
        }
    }

    //SI EL COMENTARIO NO ESTA VACIO
    if(! empty($_POST['comentario'])){
        //preguntado si ya existe una reseña de ese usuario
        $query4 = "SELECT * FROM resenas WHERE username = '".$_SESSION['user']."' AND id_paquete = '".$row['Id_paquete']."'";
        $result4 = mysqli_query($conexion, $query4);
        if(mysqli_num_rows($result4) > 0){
            //si ya existe una reseña de ese usuario, actualizarla
            $query5 = "UPDATE resenas SET resena = '".$_POST['comentario']."' WHERE username = '".$_SESSION['user']."' AND id_paquete = '".$row['Id_paquete']."'";
            $result5 = mysqli_query($conexion, $query5);
            if($result5){
                header("Location: ../Home/home.php");
            }
        }else{
        $query3 = "INSERT INTO resenas (username, id_paquete ,resena) VALUES ('".$_SESSION['user']."','".$row['Id_paquete']."','".$_POST['comentario']."')";
        $result3 = mysqli_query($conexion, $query3);
        }
        if($result3){
            header("Location: ../Home/home.php");
        }
    }

}
else{


    //caso en que la  Reseña sea  de hotel
    $query = "SELECT * FROM hotel WHERE Hotel_name = '$name'";
    $result = mysqli_query($conexion, $query);
    $row = mysqli_fetch_array($result);

    //si la cehckbox esta marcada mandar la califacion
    if(isset($_POST['flexCheckDefault']) && $_POST['flexCheckDefault'] == 'on') {
        //preguntado si ya existe una calificacion de ese usuario
        $query4 = "SELECT * FROM calificaciones_hoteles WHERE username = '".$_SESSION['user']."' AND id_hotel = '".$row['Id_hotel']."'";
        $result4 = mysqli_query($conexion, $query4);
        if(mysqli_num_rows($result4) > 0){
            //si ya existe una calificacion de ese usuario, actualizarla
            $query5 = "UPDATE calificaciones_hoteles SET limpieza = '".$_POST['limpieza']."', servicio = '".$_POST['servicio']."', decoracion = '".$_POST['decoracion']."', calidad_camas = '".$_POST['calidad_camas']."' WHERE username = '".$_SESSION['user']."' AND id_hotel = '".$row['Id_hotel']."'";
            $result5 = mysqli_query($conexion, $query5);
            if($result5){
                header("Location: ../Home/home.php");
            }
        }else{
    //insertando calificaciones del hotel

        $query2 = "INSERT INTO calificaciones_hoteles (username, id_hotel , limpieza , servicio ,decoracion, calidad_camas ) VALUES ('".$_SESSION['user']."','".$row['Id_hotel']."','".$_POST['limpieza']."','".$_POST['servicio']."','".$_POST['decoracion']."','".$_POST['calidad_camas']."')";
        $result2 = mysqli_query($conexion, $query2);
        if($result2){
            header("Location: ../Home/home.php");
        }
        }
    }

    //SI EL COMENTARIO NO ESTA VACIO
    if(! empty($_POST['comentario'])){
        //preguntado si ya existe una reseña de ese usuario
        $query4 = "SELECT * FROM resenas WHERE username = '".$_SESSION['user']."' AND id_hotel = '".$row['Id_hotel']."'";
        $result4 = mysqli_query($conexion, $query4);
        if(mysqli_num_rows($result4) > 0){
            //si ya existe una reseña de ese usuario, actualizarla
            $query5 = "UPDATE resenas SET resena = '".$_POST['comentario']."' WHERE username = '".$_SESSION['user']."' AND id_hotel = '".$row['Id_hotel']."'";
            $result5 = mysqli_query($conexion, $query5);
            if($result5){
                header("Location: ../Home/home.php");
            }
        }else{
        $query3 = "INSERT INTO resenas (username, id_hotel ,resena) VALUES ('".$_SESSION['user']."','".$row['Id_hotel']."','".$_POST['comentario']."')";
        $result3 = mysqli_query($conexion, $query3);
        if($result3){
            header("Location: ../Home/home.php");
        }
    }
}









}

