<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="../../assets/styles/home_style.css">
    <title>Document</title>
</head>
<body>

<!-- creando el header -->
<header class="header">
    <div class="logo">
        <a href="../Home/home.php"><img src="../../assets/img/logo.jpg" alt="logo de la marca"></a>
    </div>
    
    <nav>
        <ul class= "nav-links">
            <li><a href="../Carrito/carro.php">Ver carrito</a></li>
            <li><a href="../wishlist/mostrar_wishlist.php">Mi wishlist</a></li>  
            <li><a href="../InicioyRegistro/cerrar_sesion.php">Cerrar sesion</a></li>
        </ul>
    </nav>
</header>

<!-- fin del header -->


<!-- tarjeta de perfil -->

  <!--CRUD DEL USUARIO-->

  <ul class="nav justify-content-center">
    <li class="nav-item">
      <a class="nav-link active" aria-current="page" href="perfil_usuario_main.php">Informacion del perfil</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="Perfil_editar.php">Editar perfil</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="Perfil_eliminar.php">Eliminar Cuenta</a>
    </li>
  </ul>

  <!--center div with bootstrap-->
  <div class="container col-3">
    <!--- show user as a bootstrap card-->
    <div class="card" style="z-index: 0;">
      <div class="card-body">

    <form action="edicion.php" method="POST">
        <h5 class="text-center">Editar  perfil </h5>

        <div class="inputbox">
            <ion-icon name="person-outline"></ion-icon>
            <label for="">Usuario</label>
            <input type="text" name= "user">
        </div>

        <br>

        <div class="inputbox">
            <ion-icon name="person-outline"></ion-icon>
            <label for="">Nombre</label>
            <input type="text" name= "nombre">
        </div>

        <br>

        <div class="inputbox">
            <ion-icon name="mail-outline"></ion-icon>
            <label for="">Correo</label>
            <input type="text" name= "correo">
        </div>

        <br>

        <div class="inputbox">
            <ion-icon name="lock-closed-outline"></ion-icon>
            <label for="">Contraseña</label>
            <input type="password" name= "clave">
        </div>
        <!-- salto de linea -->
        <br>

        <!-- fecha de nacimiento-->
        <div class="inputbox">
            <ion-icon name="calendar-outline"></ion-icon>
            <label for="">Fecha de nacimiento</label>
            <input type="date" name= "fecha">

        </div>

        <br>
        
        <button type="submit">Guardar cambios </button>
    
        </form>


        


</body>




