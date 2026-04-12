<?php
session_start();
include('conexion.php');



$user_name = $_POST['user'];
$Clave = $_POST['clave'];


$Sql = "SELECT * FROM usuarios WHERE user = '$user_name' AND pass='$Clave'";
$result = mysqli_query($conexion, $Sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
            if ($row['user'] === $user_name && $row['pass'] === $Clave) {
                $_SESSION['user'] = $row['user'];
                $_SESSION['nombre'] = $row['name'];
                $_SESSION['correo'] = $row['correo'];
                $_SESSION['fecha'] = $row['fecha_nacimiento'];
                $_SESSION['pass'] = $row['pass'];
                header("Location: ../Home/home.php");
                exit();
            } else {
                header("Location: index_sesion.php?error=El usuario o la clave son incorrectas");
                exit();
            }

        } else {
            header("Location: index_sesion.php?error=El usuario o la clave son incorrectas");
            exit();
        }

?>