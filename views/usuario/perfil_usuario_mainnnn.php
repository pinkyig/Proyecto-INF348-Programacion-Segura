<?php 
session_start();
include("../InicioyRegistro/conexion.php");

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
      <a class="nav-link active" aria-current="page" href="#">Informacion del perfil</a>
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
      <img class="card-img-top mx-auto mt-1" src="../../assets/img/user_icon.png" style="height: em; width: 7em;"
        alt="Card image cap">
      <div class="card-body">
        <h5 class="card-title
        ">Informacion del perfil</h5>
        <p class="card-text">Nombre:
          <?php echo $_SESSION['nombre']; ?>
        </p>
        <p class="card-text">Nombre de Usuario:
          <?php echo $_SESSION['user']; ?>
        </p>
        <p class="card-text">Correo:
          <?php echo $_SESSION['correo']; ?>
        </p>

        <p class="card-text">Fecha de nacimiento:
          <?php echo $_SESSION['fecha']; ?>
        </p>
      </div>
    </div>
  </div>

  <!-- mostrando las reseñas echas por el usuario -->
  <h3 class="text-center">Reseñas del usuario</h3>

  <?php
  $user = $_SESSION['user'];
  $query = "SELECT * FROM resenas WHERE username = '$user' order by id_resena desc";
  $result = mysqli_query($conexion, $query);

  if (mysqli_num_rows($result) > 0) {
    ?>
    <table class="table">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">usuario</th>
                            <th scope="col">hotel o paquete calificado</th>
                            <th scope="col">calificado promedio</th>

                            <th scope="col">comentario</th>
                            <th scope="col"></th>
                            <th scope="col"></th>

                            </tr>
                        </thead>
                        <tbody>
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
      //obtetiendo nombre del hotel y si no es hotel es paquete
      $id_hotel = $row['id_hotel'];
      $query2 = "SELECT * FROM hotel WHERE Id_hotel = '$id_hotel'";
      $result2 = mysqli_query($conexion, $query2);
      if (mysqli_num_rows($result2) > 0) {
        $row2 = mysqli_fetch_assoc($result2);
        $name = $row2['Hotel_name'];

      } else {
        $id_paquete = $row['id_paquete'];
        $query2 = "SELECT * FROM paquetes WHERE Id_paquete = '$id_paquete'";
        $result2 = mysqli_query($conexion, $query2);
        $row2 = mysqli_fetch_assoc($result2);
        $name = $row2['Paquete_name'];
      }

      
      ?>
      <tr>
                            <th scope="row"><?php echo $i ?></th>
                            <td><?php echo $row['username'] ?></td>
                            <td><?php echo $name ?></td>
                            <td><?php echo $row['resena'] ?></td>

                            <?php
                            if($_SESSION['user'] == $row['username']){
                                ?>
                                <td>
                                    <form action="resenas_paquetes.php" method="post">
                                        <input type="hidden" name="name" value="<?php echo $name?>">
                                        <button type="submit" class="btn btn-primary">Editar</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="eliminar_resena.php" method="post">
                                        <input type="hidden" name="id_resena" value="<?php echo $row['id_resena']?>">
                                        <input type="hidden" name="id_paquete" value="<?php echo $row['id_paquete']?>">
                                        <input type="hidden" name="username" value="<?php echo $_SESSION['user']?>">
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                    </form>
                                </td>
                                <?php
                            }
                            ?>
                            </tr>
                            <?php
                            $i++;
                        }
                        ?>
                        </tbody>
                        </table>
                        <?php

                    }


                    ?>

  



  



        


</body>


