<?php   
    session_start();
    include('../InicioyRegistro/conexion.php');
    $user= $_SESSION['user'];
    //borrando la cuenta del usuario
    $query = "DELETE FROM usuarios WHERE user = '$user'";
    $resultado = mysqli_query($conexion, $query);
    if ($resultado) {
        header("Location: ../InicioyRegistro/index_sesion.php");
    }else{
        echo "no se pudo eliminar la cuenta";
    }