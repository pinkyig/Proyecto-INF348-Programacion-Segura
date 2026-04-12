<?php
session_start();
include('../InicioyRegistro/conexion.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">  
    <link href="https://www.flaticon.es/iconos-gratis/viaje" rel="icon"/>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../../assets/styles/home_style.css">
    
    <style>
    .custom-img {
        width: 250px;
        height: auto;
        object-fit: cover;
    }
    </style>
</head>
<body>

<!-- creando el header -->
<header class="header">
    <div class="logo">
        <a href="../Home/home.php"><img src="../../assets/img/logo.jpg" alt="logo de la marca"></a>
    </div>

    <!-- mostando nombre usuario -->
    <div class="user">
        <?php echo"Bienvenido: ".$_SESSION['user']; ?>
    </div>
    <nav>
        <ul class= "nav-links">
            <li><a href="../usuario/perfil_usuario_main.php">perfil</a></li>
            <li><a href="../Carrito/carro.php">Ver carrito</a></li>
            <li><a href="../wishlist/mostrar_wishlist.php">Mi wishlist</a></li>  
            <li><a href="../InicioyRegistro/cerrar_sesion.php">Cerrar sesion</a></li>   
        </ul>
    </nav>
</header>
<!-- fin del header -->

<!-- titulo genreal que doiga deseña del pquete -->
<h3 class="text-center">Reseña del paquete</h3>

<form action="resena.php" method="post" class="d-inline">
    <!-- checkbox -->
<div class="form-check">
  <input class="form-check-input" type="checkbox" value="on" id="flexCheckDefault" name="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Calificar prestaciones
  </label>


<div class="form-floating mb-4">

  <select class="form-select" id="floatingSelect" name="calidad_hotel" aria-label="Floating label select example">
    <option value="1">1 ⭐️</option>
    <option value="2">2 ⭐️</option>
    <option value="3">3 ⭐️</option>
    <option value="4">4 ⭐️</option>
    <option value="5">5 ⭐️</option>
  </select>
  <label for="floatingSelect">calidad del hotel</label>

</div>

<div class="form-floating mb-4">
    <select class="form-select" id="floatingSelect" name="transporte" aria-label="Floating label select example">
        <option value="1">1 ⭐️</option>
        <option value="2">2 ⭐️</option>
        <option value="3">3 ⭐️</option>
        <option value="4">4 ⭐️</option>
        <option value="5">5 ⭐️</option>
    </select>
    <label for="floatingSelect">transporte</label>
</div>

<div class="form-floating mb-4">
    <select class="form-select" id="floatingSelect" name="servicio" aria-label="Floating label select example">
        <option value="1">1 ⭐️</option>
        <option value="2">2 ⭐️</option>
        <option value="3">3 ⭐️</option>
        <option value="4">4 ⭐️</option>
        <option value="5">5 ⭐️</option>
    </select>
    <label for="floatingSelect">Servicios</label>
</div>

<div class="form-floating mb-5">
    <select class="form-select" id="floatingSelect" name="calidad_precio" aria-label="Floating label select example">
        <option value="1">1 ⭐️</option>
        <option value="2">2 ⭐️</option>
        <option value="3">3 ⭐️</option>
        <option value="4">4 ⭐️</option>
        <option value="5">5 ⭐️</option>
    </select>
    <label for="floatingSelect">Relacion precio/calidad</label>
</div>

<div class="form-floating mb-5">
  <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" name="comentario" style="height: 200px"></textarea>
  <label for="floatingTextarea3">Comments</label>
</div>

<input type="hidden" name="name" value="<?php echo $_POST["name"]; ?>">
<input type="submit" name="resenia" value="Enviar">

</div>
</form>

