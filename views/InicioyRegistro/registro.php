<?php
session_start();
include('conexion.php');


    $Nombre = $_POST['nombre'];
    $user_name = $_POST['user'];
    $Clave = $_POST['clave'];
    $Correo = $_POST['correo'];


    //consultado si el usuario existe
    $consulta = "SELECT * FROM Usuarios WHERE user = '$user_name'";
    $resultado = mysqli_query($conexion, $consulta);
    $filas = mysqli_num_rows($resultado);
    if ($filas > 0) {
        header("Location: index_registro.php?error=El usuario ya existe");
    }else{

        $consulta = "INSERT INTO Usuarios(user, name, correo ,pass) VALUES ('$user_name','$Nombre','$Correo','$Clave')";
        $resultado = mysqli_query($conexion, $consulta);
        if ($resultado) {
                header("Location: index_registro.php?exito=Cuenta correctamente registrada");
        }
        
    }


?>