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
    <link rel="stylesheet" href="../../assets/styles/home_style.css">
    <link rel="stylesheet" href="../../assets/styles/prueba.css">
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
        <a href="home.php"><img src="../../assets/img/logo.jpg" alt="logo de la marca"></a>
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

<!-- carrusel -->
<div id="carouselExampleIndicators" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
  </div>
  <div class="carousel-inner">

  <?php

  //consultado los paquetes y hoteles con mayor disponibilidad con limite 4

  $query = "SELECT * FROM (SELECT 'hotel' AS tipo, Hotel_name AS nombre, Rooms_dispo AS disponibilidad,url_name as imagenURL FROM hotel UNION ALL SELECT 'paquete' AS tipo, Paquete_name AS nombre, Paquetes_dispo AS disponibilidad, url_name as imagenURL FROM paquetes) AS opciones ORDER BY disponibilidad DESC LIMIT 4";
  $result = mysqli_query($conexion, $query);
  if (mysqli_num_rows($result) > 0) {
    $count = 1;
    while ($row = mysqli_fetch_array($result)) {
        $tipo = $row['tipo'];
        $nombre = $row['nombre'];
        $disponibilidad = $row['disponibilidad'];
        $imagenURL = $row['imagenURL'];
        $slide = "Slide ".$count."";


    ?>

    <div class="carousel-item active d-item">
      <img src="<?php echo $row['imagenURL']; ?>" class="d-block w-100 d-img custom-img" alt="<?php echo $slide?>">
      <div class="carousel-caption top-0 mt-4">
        <p class="mt-5 fs-3 text-uppercase">
            4 opciones con mayor disponibilidad
        </p>
        <h1 class="display-1 fw-bolder text-capitalize"><?php echo $row['nombre']; ?></h1>
        <h6><?php echo "disponibilidad: ".$row['disponibilidad']; ?></h6>

        <form action="../paquetes/perfil_paquete.php" method="post" class="d-inline">
            <input type="hidden" name="name" value="<?php echo $row["nombre"];?>">
            <button class="btn btn-primary px-4 py-2 fs-5 mt-5">informacion</button>
        </form>

      </div>
    </div>

    <?php
    $count++;
    }
}

  ?>

    <!-- <div class="carousel-item active d-item">
      <img src="../../assets/img/background6.jpg" class="d-block w-100 d-img" alt="slider 1">
      <div class="carousel-caption top-0 mt-4">
        <p class="mt-5 fs-3 text-uppercase">
            4 opciones con mayor disponibilidad
        </p>
        <h1 class="display-1 fw-bolder text-capitalize">Santiago</h1>
        <button class="btn btn-primary px-4 py-2 fs-5 mt-5">informacion</button>

      </div>
    </div> -->

  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Haz ganado un descuento!</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        este cupon te da un 10% de descuento en el total de tu compra
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <form action="../paquetes/oferta.php">
            <button type="submit" class="btn btn-primary">Usar cupon</button>
        </form>
      </div>
    </div>
  </div>
</div>




<!--boton de busqueda -->
<div class="search-bar">
        <form action="../paquetes/resultado_busqueda.php" method="POST">
            <input type="text" name="query" placeholder="Buscar paquete...">
            <input type="text" name="hotel" placeholder="Buscar hotel...">
            <div class="filter-section">
                <!-- h3 de color blanco-->
                <h3>Filtros:</h3>
                
                <label>

                

                    <input type="text" name="ciudad" placeholder="Ciudad destino">

                    <h3>Fecha de partida</h3>
                    <div class="inputbox">
                        <ion-icon name="calendar-outline"></ion-icon>
                        <input type="date" name= "fecha_inicio">
                    </div>


                    <h3>Fecha de regreso</h3>
                    <div class="inputbox">
                        <ion-icon name="calendar-outline"></ion-icon>
                        <input type="date" name= "fecha_final">
                    </div>

                </label>
            </div>
            <button type="hidden" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Buscar
            </button>

        </form>
</div>

<?php
// Consulta para obtener las 4 opciones con mayor disponibilidad
// $query = "SELECT * FROM (
//         SELECT 'hotel' AS tipo, Hotel_name AS nombre, Rooms_dispo AS disponibilidad,url_name as imagenURL
//         FROM hotel
//         UNION ALL
//         SELECT 'paquete' AS tipo, Paquete_name AS nombre, Paquetes_dispo AS disponibilidad, url_name as imagenURL
//         FROM paquetes
//     ) AS opciones
//     ORDER BY disponibilidad DESC
//     LIMIT 4";

// $result = mysqli_query($conexion, $query);
// // Consulta y procesamiento de resultados...

// if (mysqli_num_rows($result) > 0) {
//     echo '<div style="text-align: center;">';
//     echo '<h2>OPCIONES CON MÁS DISPONIBILIDAD</h2>';
//     echo '<table class="table table-bordered" style="display: inline-block;">';

//     $counter = 0;

//     while ($row = $result->fetch_assoc()) {
//         $tipo = $row['tipo'];
//         $nombre = $row['nombre'];
//         $disponibilidad = $row['disponibilidad'];
//         $imagenURL = $row['imagenURL'];

//         if ($counter % 2 == 0) {
//             echo '<tr>';
//         }
//         echo '<td>';
//         echo '<div class="card">';
//         echo "<form action='/Tarea2_BDD/views/paquetes/perfil_paquete.php' method='post' class='d-inline'>";
//         echo "<input type='hidden' name='name' value='$nombre'>";
//         echo "<button type='submit' class='card-link-button'><img src='$imagenURL' class='card-img-top custom-img' alt='Imagen'></button>";
//         echo '</form>';
//         echo '<div class="card-body">';
//         echo "<form action='/Tarea2_BDD/views/paquetes/perfil_paquete.php' method='post' class='d-inline'>";
//         echo "<input type='hidden' name='name' value='$nombre'>";
//         echo "<button type='submit' class='card-link-button'>$nombre</button>";
//         echo '</form>';
//         echo "<p class='card-text'>Disponibilidad: $disponibilidad</p>";
//         echo '</div>';
//         echo '</div>';
//         echo '</td>';

//         $counter++;

//         if ($counter % 2 == 0) {
//             echo '</tr>';
//         }
//     }

//     // Completar la última fila si es necesario
//     if ($counter % 2 != 0) {
//         echo '<td></td>'; // Celda vacía para mantener la estructura de 2 columnas
//         echo '</tr>';
//     }

//     echo '</table>';
//     echo '</div>';
// } else {
//     echo "No se encontraron opciones disponibles.";
// }

// // Cerrar la conexión y otros códigos adicionales...
?>


<!-- script con probabilidad del 50% de mostrar el modal-->
<?php 

    //consultado si el usuario tiene 1 en la columna de descuento
    $sql = "SELECT descuento FROM usuarios WHERE user = '".$_SESSION['user']."'";
    $resultado = mysqli_query($conexion, $sql);
    $row = mysqli_fetch_array($resultado);
    if($row['descuento'] != 1){
    $probabilidad = rand(0, 1);
        if ($probabilidad == 1) {
            ?>
        <script>
        window.addEventListener('DOMContentLoaded', function() {
            var miModal = document.getElementById('exampleModal');
            var miModalInstancia = new bootstrap.Modal(miModal);
            miModalInstancia.show();
        });
        </script>
<?php
    }
}
?>

<!-- Mostradno los 10 mejores hoteles y paquetes -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<?php
$query = "SELECT h.Hotel_name, AVG(ch.limpieza + ch.servicio + ch.decoracion + ch.calidad_camas) / 4 AS promedio_calificaciones
          FROM hotel h
          JOIN calificaciones_hoteles ch ON h.Id_hotel = ch.id_hotel
          GROUP BY h.Id_hotel
          ORDER BY promedio_calificaciones DESC
          LIMIT 10";
$result = mysqli_query($conexion, $query);
?>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h2>Los 10 Mejores Hoteles</h2>
                </div>
                <ul class="list-group list-group-flush">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $hotelName = $row['Hotel_name'];
                            $promedioCalificaciones = $row['promedio_calificaciones'];

                            // Obtener la URL de la imagen del hotel
                            $queryImagen = "SELECT url_name FROM hotel WHERE Hotel_name = '$hotelName'";
                            $resultImagen = mysqli_query($conexion, $queryImagen);
                            $rowImagen = mysqli_fetch_assoc($resultImagen);
                            $imageURL = $rowImagen['url_name'];
                            ?>
                            <li class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <form action="../paquetes/perfil_paquete.php" method="POST" id="hotelForm">
                                            <input type="hidden" name="name" value="<?php echo $hotelName; ?>">
                                            <input type="image" src="<?php echo $imageURL; ?>" class="card-img-top" alt="...">
                                        </form>
                                    </div>
                                    <div class="col-md-9">
                                        <h5 class="card-title">
                                            <?php echo $hotelName; ?>
                                        </h5>
                                        <span class="rating"><?php echo round($promedioCalificaciones,1); ?>&#9733;</span>
                                    </div>
                                </div>
                            </li>
                            <?php
                        }
                    } else {
                        echo "<li class='list-group-item'>No se encontraron hoteles.</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h2>Los 10 Mejores Paquetes</h2>
                </div>
                <ul class="list-group list-group-flush">
                    <?php
                    // Consulta para obtener los 10 mejores paquetes
                    $query = "SELECT p.Paquete_name, AVG(cp.calidad_hoteles + cp.transporte + cp.servicio + cp.relacion_precio_calidad) / 4 AS promedio_calificaciones, p.url_name AS imagenURL
                              FROM paquetes p
                              JOIN calificaciones_paquetes cp ON p.Id_paquete = cp.id_paquete
                              GROUP BY p.Id_paquete
                              ORDER BY promedio_calificaciones DESC
                              LIMIT 10";
                    $result = mysqli_query($conexion, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $paqueteName = $row['Paquete_name'];
                            $promedioCalificaciones = $row['promedio_calificaciones'];
                            $imageURL = $row['imagenURL'];
                            ?>
                            <li class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <form action="../paquetes/perfil_paquete.php" method="POST" id="paqueteForm">
                                            <input type="hidden" name="name" value="<?php echo $paqueteName; ?>">
                                            <input type="image" src="<?php echo $imageURL; ?>" class="card-img-top" alt="...">
                                        </form>
                                    </div>
                                    <div class="col-md-9">
                                        <h5 class="card-title">
                                            <!-- printeando el nombre del paquete -->
                                            <?php echo $paqueteName; ?>
                                        </h5>
                                        <span class="rating"><?php echo round($promedioCalificaciones,1); ?>&#9733;</span>
                                    </div>
                                </div>
                            </li>
                            <?php
                        }
                    } else {
                        echo "<li class='list-group-item'>No se encontraron paquetes.</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</div>





        
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>

</body>
</html>