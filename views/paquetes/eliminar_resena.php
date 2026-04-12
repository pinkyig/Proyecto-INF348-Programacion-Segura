<?php
    include("../InicioyRegistro/conexion.php");
    session_start();
    //obtener el id del paquete
    $id_resena= $_POST['id_resena'];


    //borrando la calificacion

    $query = "SELECT * FROM resenas WHERE id_resena = '$id_resena'";
    $result = mysqli_query($conexion, $query);
    $row = mysqli_fetch_array($result);
    $id_hotel = $row['id_hotel'];
    $id_paquete = $row['id_paquete'];
     if ($id_hotel !== null){
        //borradno reseña de hotel 
        $query = "DELETE FROM calificaciones_hoteles WHERE id_hotel = '$id_hotel' and username = '$_SESSION[user]'";
        $result = mysqli_query($conexion, $query);

     }else{
        //borrando reseña de paquete
        $query = "DELETE FROM calificaciones_paquetes WHERE id_paquete = '$id_paquete' and username = '$_SESSION[user]'";
        $result = mysqli_query($conexion, $query);
     }



    //borrar la reseña
    $query = "DELETE FROM resenas WHERE id_resena = '$id_resena'";
    $result = mysqli_query($conexion, $query);
    
    if($result){
        header("Location: ../Home/home.php");
    }