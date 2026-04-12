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




<!-- mostrando resiltados de la busqueda -->
<h1>Paquetes</h1>

<?php

//caso en que no se haya rellenado ningun filtro de bisqueda
if( empty($_POST['ciudad']) && empty($_POST['fecha_inicio']) && empty($_POST['fecha_final'])){
    //mostrando todos los paquetes con el nombre de busqueda
    $query = "SELECT * FROM paquetes WHERE Paquete_name LIKE '%".$_POST['query']."%'";
    $result = mysqli_query($conexion, $query);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
    ?>
    <!-- Mostrando la informacion en cards de bootstrap-->

    <div class="col-sm-4 p-4">
    <div class='card w-100 h-100 p-2'>
                <div class="card">
                    <!-- render a image as form -->
                    <form action="perfil_paquete.php" method="POST">
                        <input type="hidden" name="name" value="<?php echo $row['Paquete_name']; ?>">
                        <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                    </form>
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                <?php echo $row["Paquete_name"]; ?>
                            </a>
                        </h5>
                        <p class="card-text">
                            <?php echo $row["Aerolinea_ida"]; ?>
                        </p>

                        <form action="perfil_paquete.php" method="post" class="d-inline">
                            <input type="hidden" name="name" value="<?php echo $row["Paquete_name"]; ?>">
                            <input type="submit" name="detail" value="Ver Detalles">
                        </form>


                        <form action="resenas_paquetes.php" method="post" class="d-inline">
                            <?php
                            $query2 = "SELECT * FROM compras_paq WHERE id_paquete = '".$row["Id_paquete"]."' and username = '".$_SESSION['user']."'";
                            $result2 = mysqli_query($conexion, $query2);
                            if (mysqli_num_rows($result2) > 0) {
                                
                            ?>
                            <input type="hidden" name="name" value="<?php echo $row["Paquete_name"]; ?>">
                            <input type="submit" name="detail" value="Reseña">
                            <?php
                            }else{
                                echo '<button type="button" class="btn btn-outline-success" disabled>Reseña</button>';
                            }
                            ?>

                        </form>

            </div>
        </div>
    </div>
</div>

    <?php
        }
    }
    else{
        echo "no se encontraron resultados";
    }
}elseif( empty($_POST['fecha_inicio']) && empty($_POST['fecha_final'])){
    //<!-- caso en que se haya rellenado el filtro de ciudad -->

    //mostrando todos los paquetes con el nombre de busqueda
    $query = "SELECT * FROM paquetes WHERE Paquete_name LIKE '%".$_POST['query']."%' AND Ciudad1 = '".$_POST['ciudad']."' or Ciudad2 = '".$_POST['ciudad']."' or Ciudad3 = '".$_POST['ciudad']."'";
    $result = mysqli_query($conexion, $query);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            ?>
            <!-- Mostrando la informacion en cards de bootstrap-->
            <div class="col-sm-4 p-4">
                        <div class="card w-100 h-100 p-2">
                            <!-- render a image as form -->
                            <form action="perfil_paquete.php" method="POST">
                                <input type="hidden" name="name" value="<?php echo $row['Paquete_name']; ?>">
                                <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                            </form>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                        <?php echo $row["Paquete_name"]; ?>
                                    </a>
                                </h5>
                                <p class="card-text">
                                    <?php echo $row["Aerolinea_ida"]; ?>
                                </p>
                                <form action="perfil_paquete.php" method="post" class="d-inline">
                                    <input type="hidden" name="id_paquete" value="<?php echo $row["Id_paquete"]; ?>">
                                    <input type="submit" name="detail" value="Ver Detalles">
                                </form>
                                <form action="perfil_paquete.php" method="post" class="d-inline">
                                    <input type="hidden" name="id_paquete" value="<?php echo $row["Id_paquete"]; ?>">
                                    <input type="submit" name="resenia" value="Reseña">
                                </form>
                            </div>
                        </div>
                    </div>
            <?php
            
        }
    }
    else{
        echo "no se encontraron resultados";
    }
}elseif(empty($_POST['ciudad']) && empty($_POST['fecha_final'])){
        $query = "SELECT * FROM paquetes WHERE Paquete_name LIKE '%".$_POST['query']."%' AND Fecha_salida = '".$_POST['fecha_inicio']."'";
        $result = mysqli_query($conexion, $query);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
                ?>
                <!-- Mostrando la informacion en cards de bootstrap-->
                <div class="col-sm-4 p-4">
                            <div class="card w-100 h-100 p-2">
                                <!-- render a image as form -->
                                <form action="perfil_paquete.php" method="POST">
                                     <input type="hidden" name="name" value="<?php echo $row['Paquete_name']; ?>">
                                    <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                                </form>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                            <?php echo $row["Paquete_name"]; ?>
                                        </a>
                                    </h5>
                                    <p class="card-text">
                                        <?php echo $row["Aerolinea_ida"]; ?>
                                    </p>
                                    <form action="perfil_paquete.php" method="post" class="d-inline">
                                        <input type="hidden" name="id_paquete" value="<?php echo $row["Id_paquete"]; ?>">
                                        <input type="submit" name="detail" value="Ver Detalles">
                                    </form>
                                    <form action="perfil_paquete.php" method="post" class="d-inline">
                                        <input type="hidden" name="id_paquete" value="<?php echo $row["Id_paquete"]; ?>">
                                        <input type="submit" name="resenia" value="Reseña">
                                    </form>
                                </div>
                            </div>
                        </div>
                <?php

            }
        }
        else{
            echo "no se encontraron resultados";
        }

    }elseif(empty($_POST['ciudad']) && empty($_POST['fecha_inicio'])){
        //caso en que se haya rellenado el filtro de fecha final pero en blanco ciuda/es de destino

        $query = "SELECT * FROM paquetes WHERE Paquete_name LIKE '%".$_POST['query']."%' AND Fecha_llegada = '".$_POST['fecha_final']."'";
        $result = mysqli_query($conexion, $query);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
                ?>
                <!-- Mostrando la informacion en cards de bootstrap-->
                <div class="col-sm-4 p-4">
                            <div class="card w-100 h-100 p-2">
                                <!-- render a image as form -->
                                <form action="perfil_paquete.php" method="POST">
                                        <input type="hidden" name="name" value="<?php echo $row['Paquete_name']; ?>">
                                        <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                                </form>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                            <?php echo $row["Paquete_name"]; ?>
                                        </a>
                                    </h5>
                                    <p class="card-text">
                                        <?php echo $row["Aerolinea_ida"]; ?>
                                    </p>
                                    <form action="perfil_paquete.php" method="post" class="d-inline">
                                        <input type="hidden" name="id_paquete" value="<?php echo $row["Id_paquete"]; ?>">
                                        <input type="submit" name="detail" value="Ver Detalles">
                                    </form>
                                    <form action="perfil_paquete.php" method="post" class="d-inline">
                                        <input type="hidden" name="id_paquete" value="<?php echo $row["Id_paquete"]; ?>">
                                        <input type="submit" name="resenia" value="Reseña">
                                    </form>
                                </div>
                            </div>
                    </div>
                <?php
            }
        }
        else{
            echo "no se encontraron resultados";
        }

    }elseif(empty($_POST['fecha_final'])){
        $query = "SELECT * FROM paquetes WHERE Paquete_name LIKE '%".$_POST['query']."%' AND Fecha_salida = '".$_POST['fecha_inicio']."' AND Ciudad1 = '".$_POST['ciudad']."' or Ciudad2 = '".$_POST['ciudad']."' or Ciudad3 = '".$_POST['ciudad']."'";
        $result = mysqli_query($conexion, $query);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
                ?>
                <!-- Mostrando la informacion en cards de bootstrap-->
                <div class="col-sm-4 p-4">
                            <div class="card w-100 h-100 p-2">
                                <!-- render a image as form -->
                                <form action="perfil_paquete.php" method="POST">
                                     <input type="hidden" name="name" value="<?php echo $row['Paquete_name']; ?>">
                                    <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                                </form>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                            <?php echo $row["Paquete_name"]; ?>
                                        </a>
                                    </h5>
                                    <p class="card-text">
                                        <?php echo $row["Aerolinea_ida"]; ?>
                                    </p>
                                    <form action="perfil_paquete.php" method="post" class="d-inline">
                                        <input type="hidden" name="id_paquete" value="<?php echo $row["Id_paquete"]; ?>">
                                        <input type="submit" name="detail" value="Ver Detalles">
                                    </form>
                                    <form action="perfil_paquete.php" method="post" class="d-inline">
                                        <input type="hidden" name="id_paquete" value="<?php echo $row["Id_paquete"]; ?>">
                                        <input type="submit" name="resenia" value="Reseña">
                                    </form>
                                </div>
                            </div>
                    </div>
                <?php
            }
        }
        else{
            echo "no se encontraron resultados";
        }



    }elseif(empty($_POST['fecha_inicio'])){
        $query = "SELECT * FROM paquetes WHERE Paquete_name LIKE '%".$_POST['query']."%' AND Fecha_llegada = '".$_POST['fecha_final']."' AND Ciudad1 = '".$_POST['ciudad']."' or Ciudad2 = '".$_POST['ciudad']."' or Ciudad3 = '".$_POST['ciudad']."'";
        $result = mysqli_query($conexion, $query);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
        ?>
        <!-- Mostrando la informacion en cards de bootstrap-->
    
        <div class="col-sm-4 p-4">
        <div class='card w-100 h-100 p-2'>
                    <div class="card">
                        <!-- render a image as form -->
                        <form action="perfil_paquete.php" method="POST">
                            <input type="hidden" name="name" value="<?php echo $row['Paquete_name']; ?>">
                            <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                        </form>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                    <?php echo $row["Paquete_name"]; ?>
                                </a>
                            </h5>
                            <p class="card-text">
                                <?php echo $row["Aerolinea_ida"]; ?>
                            </p>
    
                            <form action="perfil_paquete.php" method="post" class="d-inline">
                                <input type="hidden" name="name" value="<?php echo $row["Paquete_name"]; ?>">
                                <input type="submit" name="detail" value="Ver Detalles">
                            </form>
    
    
                            <form action="resenas_paquetes.php" method="post" class="d-inline">
                                <?php
                                $query2 = "SELECT * FROM compras_paq WHERE id_paquete = '".$row["Id_paquete"]."' and username = '".$_SESSION['user']."'";
                                $result2 = mysqli_query($conexion, $query2);
                                if (mysqli_num_rows($result2) > 0) {
                                    
                                ?>
                                <input type="hidden" name="name" value="<?php echo $row["Paquete_name"]; ?>">
                                <input type="submit" name="detail" value="Reseña">
                                <?php
                                }else{
                                    echo '<button type="button" class="btn btn-outline-success" disabled>Reseña</button>';
                                }
                                ?>
    
                            </form>
    
                </div>
            </div>
        </div>
    </div>
    
        <?php
            }
        }
        else{
            echo "no se encontraron resultados";
        }

    }elseif(empty($_POST['ciudad'])){
        $query = "SELECT * FROM paquetes WHERE Paquete_name LIKE '%".$_POST['query']."%' AND Fecha_llegada = '".$_POST['fecha_final']."' AND Fecha_salida = '".$_POST['fecha_inicio']."'";
        $result = mysqli_query($conexion, $query);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
        ?>
        <!-- Mostrando la informacion en cards de bootstrap-->
    
        <div class="col-sm-4 p-4">
        <div class='card w-100 h-100 p-2'>
                    <div class="card">
                        <!-- render a image as form -->
                        <form action="perfil_paquete.php" method="POST">
                            <input type="hidden" name="name" value="<?php echo $row['Paquete_name']; ?>">
                            <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                        </form>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                    <?php echo $row["Paquete_name"]; ?>
                                </a>
                            </h5>
                            <p class="card-text">
                                <?php echo $row["Aerolinea_ida"]; ?>
                            </p>
    
                            <form action="perfil_paquete.php" method="post" class="d-inline">
                                <input type="hidden" name="name" value="<?php echo $row["Paquete_name"]; ?>">
                                <input type="submit" name="detail" value="Ver Detalles">
                            </form>
    
    
                            <form action="resenas_paquetes.php" method="post" class="d-inline">
                                <?php
                                $query2 = "SELECT * FROM compras_paq WHERE id_paquete = '".$row["Id_paquete"]."' and username = '".$_SESSION['user']."'";
                                $result2 = mysqli_query($conexion, $query2);
                                if (mysqli_num_rows($result2) > 0) {
                                    
                                ?>
                                <input type="hidden" name="name" value="<?php echo $row["Paquete_name"]; ?>">
                                <input type="submit" name="detail" value="Reseña">
                                <?php
                                }else{
                                    echo '<button type="button" class="btn btn-outline-success" disabled>Reseña</button>';
                                }
                                ?>
    
                            </form>
    
                </div>
            </div>
        </div>
    </div>
    
        <?php
            }
        }
        else{
            echo "no se encontraron resultados";
        }
        
        
    }elseif(isset($_POST['ciudad']) && isset($_POST['fecha_inicio']) && isset($_POST['fecha_final'])){
        $query = "SELECT * FROM paquetes WHERE Paquete_name LIKE '%".$_POST['query']."%' AND Fecha_llegada = '".$_POST['fecha_final']."' AND Fecha_salida = '".$_POST['fecha_inicio']."' AND Ciudad1 = '".$_POST['ciudad']."' or Ciudad2 = '".$_POST['ciudad']."' or Ciudad3 = '".$_POST['ciudad']."'";
        $result = mysqli_query($conexion, $query);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_array($result)) {
        ?>
        <!-- Mostrando la informacion en cards de bootstrap-->
    
        <div class="col-sm-4 p-4">
        <div class='card w-100 h-100 p-2'>
                    <div class="card">
                        <!-- render a image as form -->
                        <form action="perfil_paquete.php" method="POST">
                            <input type="hidden" name="name" value="<?php echo $row['Paquete_name']; ?>">
                            <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                        </form>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                    <?php echo $row["Paquete_name"]; ?>
                                </a>
                            </h5>
                            <p class="card-text">
                                <?php echo $row["Aerolinea_ida"]; ?>
                            </p>
    
                            <form action="perfil_paquete.php" method="post" class="d-inline">
                                <input type="hidden" name="name" value="<?php echo $row["Paquete_name"]; ?>">
                                <input type="submit" name="detail" value="Ver Detalles">
                            </form>
    
    
                            <form action="resenas_paquetes.php" method="post" class="d-inline">
                                <?php
                                $query2 = "SELECT * FROM compras_paq WHERE id_paquete = '".$row["Id_paquete"]."' and username = '".$_SESSION['user']."'";
                                $result2 = mysqli_query($conexion, $query2);
                                if (mysqli_num_rows($result2) > 0) {
                                    
                                ?>
                                <input type="hidden" name="name" value="<?php echo $row["Paquete_name"]; ?>">
                                <input type="submit" name="detail" value="Reseña">
                                <?php
                                }else{
                                    echo '<button type="button" class="btn btn-outline-success" disabled>Reseña</button>';
                                }
                                ?>
    
                            </form>
    
                </div>
            </div>
        </div>
    </div>
    
        <?php
            }
        }
        else{
            echo "no se encontraron resultados";
        }
                
    }



//hoteles
echo"<h1>Hoteles</h1>";


//Caso en que solo escriba el nombre del hotel

if(empty($_POST['ciudad'])){
    $query = "SELECT * FROM hotel WHERE Hotel_name LIKE '%".$_POST['hotel']."%'";
    $result = mysqli_query($conexion, $query);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            ?>
            <!-- Mostrando la informacion en cards de bootstrap-->
            <div class="col-sm-4 p-4">
                        <div class="card w-100 h-100 p-2">
                            <!-- render a image as form -->
                            <form action="perfil_paquete.php" method="POST">
                                <input type="hidden" name="name" value="<?php echo $row['Hotel_name']; ?>">
                                <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                            </form>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                        <?php echo $row["Hotel_name"]; ?>
                                    </a>
                                </h5>
                                <p class="card-text">
                                    <?php echo $row["Hotel_city"]; ?>
                                </p>
                                <form action="perfil_paquete.php" method="post" class="d-inline">
                                    <input type="hidden" name="name" value="<?php echo $row["Hotel_name"]; ?>">
                                    <input type="submit" name="detail" value="Ver Detalles">
                                </form>


                                <form action="resenas_hoteles.php" method="post" class="d-inline">
                                    <?php
                                        $query2 = "SELECT * FROM compras_hotel WHERE id_hotel= '".$row["Id_hotel"]."' and username = '".$_SESSION['user']."'";
                                        $result2 = mysqli_query($conexion, $query2);
                                        if (mysqli_num_rows($result2) > 0) {
                                            
                                        ?>
                                            <input type="hidden" name="name" value="<?php echo $row["Hotel_name"]; ?>">
                                            <input type="submit" name="resenia" value="Reseña">
                                        <?php
                                        }else{
                                            echo '<button type="button" class="btn btn-outline-success" disabled>Reseña</button>';
                                        }
                                        ?>
                                </form>
                                
                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            else{
                echo "no se encontraron resultados";
            }
        } else{
            $query= "SELECT * FROM hotel WHERE Hotel_name LIKE '%".$_POST['hotel']."%' AND Hotel_city = '".$_POST['ciudad']."'";
            $result = mysqli_query($conexion, $query);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                    ?>
                                <!-- Mostrando la informacion en cards de bootstrap-->
            <div class="col-sm-4 p-4">
                        <div class="card w-100 h-100 p-2">
                            <!-- render a image as form -->
                            <form action="perfil_paquete.php" method="POST">
                                <input type="hidden" name="name" value="<?php echo $row['Hotel_name']; ?>">
                                <input type="image" src="<?php echo $row['url_name']; ?>" class="card-img-top" alt="...">
                            </form>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="perfil_paquete.php" style="text-decoration: none; color: black;">
                                        <?php echo $row["Hotel_name"]; ?>
                                    </a>
                                </h5>
                                <p class="card-text">
                                    <?php echo $row["Hotel_city"]; ?>
                                </p>
                                <form action="perfil_paquete.php" method="post" class="d-inline">
                                    <input type="hidden" name="name" value="<?php echo $row["Hotel_name"]; ?>">
                                    <input type="submit" name="detail" value="Ver Detalles">
                                </form>
                                
                                <form action="resenas_hoteles.php" method="post" class="d-inline">
                                    <?php
                                        $query2 = "SELECT * FROM compras_hotel WHERE id_hotel= '".$row["Id_hotel"]."' and username = '".$_SESSION['user']."'";
                                        $result2 = mysqli_query($conexion, $query2);
                                        if (mysqli_num_rows($result2) > 0) {
                                            
                                        ?>
                                            <input type="hidden" name="name" value="<?php echo $row["Hotel_name"]; ?>">
                                            <input type="submit" name="resenia" value="Reseña">
                                        <?php
                                        }else{
                                            echo '<button type="button" class="btn btn-outline-success" disabled>Reseña</button>';
                                        }
                                        ?>
                                </form>
                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            else{
                echo "no se encontraron resultados";
            }
        }
        ?>

</body>
</html>














