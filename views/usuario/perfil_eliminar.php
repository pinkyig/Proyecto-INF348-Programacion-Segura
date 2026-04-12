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

  <!-- boton de elimnar, estilizado y centrado al medio de la panatalla con un form-->
    <div class="container">
        <div class="row">
        <div class="col text-center">
        </div>
        <div class="col text-center">
            <form action="eliminacion.php">
            <button type="submit" class="btn btn-danger">Eliminar Cuenta</button>
            </form>
        </div>
        <div class="col-sm">
        </div>
        </div>

