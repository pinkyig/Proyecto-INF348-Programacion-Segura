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

    <title>Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">  
    <link href="https://www.flaticon.es/iconos-gratis/viaje" rel="icon"/>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../../assets/styles/home_style.css">

</head>
<body>

<!-- Incico del header-->
<header class="header">
    <div class="logo">
        <a href="../Home/home.php"><img src="../../assets/img/logo.jpg" alt="logo de la marca"></a>
    </div>
    
    <!-- mostando nombre usuario -->
    <div class="user">
        <?php echo "Bienvenido: " . $_SESSION['user']; ?>
    </div>
    <nav>
        <ul class="nav-links">
            <li><a href="../usuario/perfil_usuario_main.php">Perfil</a></li>
            <li><a href="../carrito/carro.php">Carrito</a></li>
            <li><a href="#">Cerrar sesión</a></li>
        </ul>
    </nav>
</header>
<!-- Fin del header-->

<!-- Paquetes en wishlist -->
<div class="container-fluid px-4">
    <h1 class="mt-4"></h1>
    <div class="row">
        <div class="col-xl-12 col-md-12">
            <div class="card bg-dark text-white mb-4">
                <div class="card-body">Paquetes en wishlist</div>
                <table class="table table-dark table-striped-columns table-bordered border-light">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nombre del paquete</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php

                        $user = $_SESSION['user'];

                        // Obtener paquetes en la wishlist del usuario
                        $query = "SELECT * FROM wishlist WHERE username = '$user' AND id_paquete IS NOT NULL";
                        $resultado = mysqli_query($conexion, $query);

                        if (mysqli_num_rows($resultado) > 0) {
                            while ($row = mysqli_fetch_array($resultado)) {
                                $id_paquete = $row['id_paquete'];

                                $query2 = "SELECT Paquete_name, url_name FROM paquetes WHERE Id_paquete = $id_paquete";
                                $resultado2 = mysqli_query($conexion, $query2);
                                $row2 = mysqli_fetch_array($resultado2);

                                echo "<tr>";
                                echo "<th scope='row'>" . $row['id_paquete'] . "</th>";
                                echo "<td><img src='" . $row2['url_name'] . "' width='200' height='200'>" ." ".$row2['Paquete_name'] . "</td>";
                                //echo "<td>" . $row2['Paquete_name'] . "</td>";
                                //echo "<td><img src='" . $row2['url_name'] . "' width='200' height='200'></td>";
                                echo "<td><a href='eliminar.php?id=" . $row['id_paquete'] . "'>Eliminar</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No hay paquetes en la wishlist</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Hoteles en wishlist -->
<div class="container-fluid px-4">
    <h1 class="mt-4"></h1>
    <div class="row">
        <div class="col-xl-12 col-md-12">
            <div class="card bg-dark text-white mb-4">
                <div class="card-body">Hoteles en wishlist</div>
                <table class="table table-dark table-striped-columns table-bordered border-light">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nombre del hotel</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $query = "SELECT * FROM wishlist WHERE username = '$user' AND id_hotel IS NOT NULL";
                        $resultado = mysqli_query($conexion, $query);

                        if (mysqli_num_rows($resultado) > 0) {
                            while ($row = mysqli_fetch_array($resultado)) {
                                $id_hotel = $row['id_hotel'];

                                $query2 = "SELECT Hotel_name, url_name FROM hotel WHERE Id_hotel = $id_hotel";
                                $resultado2 = mysqli_query($conexion, $query2);
                                $row2 = mysqli_fetch_array($resultado2);

                                echo "<tr>";
                                echo "<th scope='row'>" . $row['id_hotel'] . "</th>";
                                // mostar imagen y nombre del hotel en la misma celda
                                echo "<td><img src='" . $row2['url_name'] . "' width='200' height='200'>" ." ".$row2['Hotel_name'] . "</td>";
                                //echo "<td>" . $row2['Hotel_name'] . "</td>";
                                //echo "<td><img src='" . $row2['url_name'] . "' width='100' height='100'></td>";
                                echo "<td><a href='eliminar.php?id=" . $row['id_hotel'] . "'>Eliminar</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No hay hoteles en la wishlist</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>




</body>
</html>
