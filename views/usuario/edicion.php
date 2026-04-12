<?php

session_start();
include('../InicioyRegistro/conexion.php');

$new_user= $_POST['user'];
$new_name= $_POST['nombre'];
$new_correo= $_POST['correo'];
$new_date= $_POST['fecha'];
$new_pass = $_POST['clave'];


//si el usuario no esta vacio
if (! empty($new_user)){

    $actual_user= $_SESSION['user'];

    $consulta="UPDATE usuarios SET user='$new_user' WHERE user ='$actual_user'";
    $resultado = mysqli_query($conexion,$consulta);

    $_SESSION['user'] = $new_user;
  
    
    header("location: perfil_usuario_main.php");
}

//si el nombre no esta vacio
if (! empty($new_name)){

    $actual_name= $_SESSION['nombre'];

    $consulta="UPDATE usuarios SET name='$new_name' WHERE name ='$actual_name'";
    $resultado = mysqli_query($conexion,$consulta);

    $_SESSION['nombre'] = $new_name;
    
    header("location: perfil_usuario_main.php");
}

//si el correo no esta vacio
if (! empty($new_correo)){

    $actual_correo= $_SESSION['correo'];

    $consulta="UPDATE usuarios SET correo='$new_correo' WHERE correo ='$actual_correo'";
    $resultado = mysqli_query($conexion,$consulta);

    $_SESSION['correo'] = $new_correo;
    
    header("location: perfil_usuario_main.php");
}

//si la fecha no esta vacia
if (! empty($new_date)){

    $actual_date= $_SESSION['fecha'];
    $actual_user= $_SESSION['user'];

    $consulta="UPDATE usuarios SET fecha_nacimiento='$new_date' WHERE user ='$actual_user'";
    $resultado = mysqli_query($conexion,$consulta);

    $_SESSION['fecha'] = $new_date;
    
    header("location: perfil_usuario_main.php");
}

//si la contraseña no esta vacia
if (! empty($new_pass)){

    $actual_pass= $_SESSION['pass'];
    $actual_user= $_SESSION['user'];

    $consulta="UPDATE usuarios SET pass='$new_pass' WHERE user ='$actual_user'";
    $resultado = mysqli_query($conexion,$consulta);

    $_SESSION['pass'] = $new_pass;
    
    header("location: perfil_usuario_main.php");
}