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
          <?php $user = $_SESSION['user']; ?>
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

        
<?php

// Consulta SQL para calificaciones de hoteles
$sql_hoteles = "SELECT ch.username, ch.id_calificacion, ch.id_hotel, ch.limpieza, ch.servicio, ch.decoracion, ch.calidad_camas
                FROM calificaciones_hoteles ch
                WHERE ch.username = '$user' order by ch.id_calificacion desc";

// Consulta SQL para calificaciones de paquetes
$sql_paquetes = "SELECT cp.username, cp.id_calificacion, cp.id_paquete, cp.calidad_hoteles, cp.transporte, cp.servicio, cp.relacion_precio_calidad
                 FROM calificaciones_paquetes cp
                 WHERE cp.username = '$user' order by cp.id_calificacion desc";

// Consulta SQL para reseñas
$sql_resenas = "SELECT r.username, r.id_resena, r.resena, r.id_hotel, r.id_paquete
                FROM resenas r
                WHERE r.username = '$user' order by r.id_resena desc";

// Ejecutar la consulta de calificaciones de hoteles
$resultado_hoteles = mysqli_query($conexion, $sql_hoteles);

// Ejecutar la consulta de calificaciones de paquetes
$resultado_paquetes = mysqli_query($conexion, $sql_paquetes);

// Ejecutar la consulta de reseñas
$resultado_resenas = mysqli_query($conexion, $sql_resenas);

echo "<h5 class='card-title'>Calificaciones de Hoteles</h5>";

// Verificar si hay resultados de calificaciones de hoteles
if (mysqli_num_rows($resultado_hoteles) > 0) {
    // Recorrer los resultados y mostrar la información de calificaciones de hoteles
    while ($row = mysqli_fetch_assoc($resultado_hoteles)) {
        // Acceder a los campos de cada fila
        $username = $row['username'];
        $id_calificacion = $row['id_calificacion'];
        $id_hotel = $row['id_hotel'];
        $limpieza = $row['limpieza'];
        $servicio = $row['servicio'];
        $decoracion = $row['decoracion'];
        $calidad_camas = $row['calidad_camas'];

        //obteniendo el nombre del hotel
        $query2 = "SELECT * FROM hotel WHERE Id_hotel = '$id_hotel'";
        $result2 = mysqli_query($conexion, $query2);
        $row2 = mysqli_fetch_assoc($result2);
        $name = $row2['Hotel_name'];

        // Mostrar la información en la sección correspondiente
        echo "<div class='card mb-3'>";
        echo "<div class='card-body'>";
        echo "<h6 class='card-subtitle mb-2 text-muted'>ID Calificación: $id_calificacion</h6>";
        if ($id_hotel !== null) {
            echo "<p class='card-text'>Nombre hotel: $name</p>";
        }
        echo "<p class='card-text'>Limpieza: $limpieza&#9733;</p>";
        echo "<p class='card-text'>Servicio: $servicio&#9733;</p>";
        echo "<p class='card-text'>Decoración: $decoracion&#9733;</p>";
        echo "<p class='card-text'>Calidad de Camas: $calidad_camas&#9733;</p>";
        $promedio = ($limpieza + $servicio + $decoracion + $calidad_camas) / 4;
        echo "<p class='card-text'>Promedio: $promedio&#9733;</p>";
        echo "</div>";
        echo "</div>";
    }
} else {
    echo "<p>No se encontraron calificaciones de hoteles.</p>";
}

echo "<h5 class='card-title'>Calificaciones de Paquetes</h5>";

// Verificar si hay resultados de calificaciones de paquetes
if (mysqli_num_rows($resultado_paquetes) > 0) {
    // Recorrer los resultados y mostrar la información de calificaciones de paquetes
    while ($row = mysqli_fetch_assoc($resultado_paquetes)) {
        // Acceder a los campos de cada fila
        $username = $row['username'];
        $id_calificacion = $row['id_calificacion'];
        $id_paquete = $row['id_paquete'];
        $calidad_hoteles = $row['calidad_hoteles'];
        $transporte = $row['transporte'];
        $servicio = $row['servicio'];
        $relacion_precio_calidad = $row['relacion_precio_calidad'];

        //obteniendo el nombre del paquete
        $query2 = "SELECT * FROM paquetes WHERE Id_paquete = '$id_paquete'";
        $result2 = mysqli_query($conexion, $query2);
        $row2 = mysqli_fetch_assoc($result2);
        $name = $row2['Paquete_name'];

        // Mostrar la información en la sección correspondiente
        echo "<div class='card mb-3'>";
        echo "<div class='card-body'>";
        echo "<h6 class='card-subtitle mb-2 text-muted'>ID Calificación: $id_calificacion</h6>";
        if ($id_paquete !== null) {
            echo "<p class='card-text'>nombre Paquete: $name</p>";
        }
        echo "<p class='card-text'>Calidad de Hoteles: $calidad_hoteles&#9733;</p>";
        echo "<p class='card-text'>Transporte: $transporte&#9733;</p>";
        echo "<p class='card-text'>Servicio: $servicio&#9733;</p>";
        echo "<p class='card-text'>Relación Precio-Calidad: $relacion_precio_calidad&#9733;</p>";
        $promedio = ($calidad_hoteles + $transporte + $servicio + $relacion_precio_calidad) / 4;
        echo "<p class='card-text'>Promedio: $promedio&#9733;</p>";
        echo "</div>";
        echo "</div>";
    }
} else {
    echo "<p>No se encontraron calificaciones de paquetes.</p>";
}

echo "<h5 class='card-title'>Reseñas</h5>";

// Verificar si hay resultados de reseñas
if (mysqli_num_rows($resultado_resenas) > 0) {
    // Recorrer los resultados y mostrar la información de reseñas
    while ($row = mysqli_fetch_assoc($resultado_resenas)) {
        // Acceder a los campos de cada fila
        $id_resena = $row['id_resena'];
        $resena = $row['resena'];
        $id_hotel = $row['id_hotel'];
        $id_paquete = $row['id_paquete'];

                //obteniendo el nombre del hotel
                $query2 = "SELECT * FROM hotel WHERE Id_hotel = '$id_hotel'";
                $result2 = mysqli_query($conexion, $query2);
                $row2 = mysqli_fetch_assoc($result2);
                $name1 = $row2['Hotel_name'];

                $id_paquete = $row['id_paquete'];
                $query2 = "SELECT * FROM paquetes WHERE Id_paquete = '$id_paquete'";
                $result2 = mysqli_query($conexion, $query2);
                $row2 = mysqli_fetch_assoc($result2);
                $name2 = $row2['Paquete_name'];





        // Mostrar la información en la sección correspondiente
        echo "<div class='card mb-3'>";
        echo "<div class='card-body'>";
        echo "<h6 class='card-subtitle mb-2 text-muted'>ID Reseña: $id_resena</h6>";
        if ($id_hotel !== null) {
            echo "<p class='card-text'>Nombre Hotel: $name1 </p>";
        }
        if ($id_paquete !== null) {
            echo "<p class='card-text'>Nombre Paquete: $name2 </p>";
        }
        echo "<p class='card-text'>Reseña: $resena</p>";
        echo "</div>";
        echo "</div>";
    }
} else {
    echo "<p>No se encontraron reseñas.</p>";
}

?>


</body>


