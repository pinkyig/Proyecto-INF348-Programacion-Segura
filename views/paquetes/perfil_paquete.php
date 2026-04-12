<?php
    include("../InicioyRegistro/conexion.php");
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../../assets/styles/home_style.css">
    <title>Document</title>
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
            <li><a href="../wishlist/mostrar_wishlist.php">Mi Wishlist</a></li>
            <li><a href="../InicioyRegistro/cerrar_sesion.php">Cerrar sesion</a></li>
        </ul>
    </nav>
</header>
<!-- fin del header -->

<?php

    $name= $_POST['name'];

    $query = "SELECT * FROM paquetes WHERE Paquete_name = '$name'";
    $result = mysqli_query($conexion, $query);
    $row = mysqli_fetch_array($result);
    if (mysqli_num_rows($result) > 0) {
        //Datos de hotel 1
        $id_hotel1= $row['Id_hotel1'];
        $query = "SELECT * FROM hotel WHERE Id_hotel = '$id_hotel1'";
        $result = mysqli_query($conexion, $query);
        $row1 = mysqli_fetch_array($result);

        //Datos de hotel 2
        $id_hotel2= $row['Id_hotel2'];
        $query = "SELECT * FROM hotel WHERE Id_hotel = '$id_hotel2'";
        $result = mysqli_query($conexion, $query);
        $row2 = mysqli_fetch_array($result);

        //Datos de hotel 3
        $id_hotel3= $row['Id_hotel3'];
        $query = "SELECT * FROM hotel WHERE Id_hotel = '$id_hotel3'";
        $result = mysqli_query($conexion, $query);
        $row3 = mysqli_fetch_array($result);


    ?>
    <div class="card p-5" style="z-index: 0;">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <img src="<?php echo $row['url_name'] ?>" class="img-fluid" alt="Responsive image">
                </div>
                <div class="col-md-8">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Nombre del paquete</th>
                                <td><?php echo $row['Paquete_name'] ?></td>
                            </tr>
                            <tr>
                                <th>Aerolinia de ida</th>
                                <td><?php echo $row['Aerolinea_ida'] ?></td>
                            </tr>
                            <tr>
                                <th>Aerolinia de vuelta</th>
                                <td><?php echo $row['Aerolinea_vuelta'] ?></td>
                            </tr>
                            <tr>
                                <th>Destinos incluidos en el paquete</th>
                                <td><?php echo $row['Ciudad1']." - ".$row['Ciudad2']." - ".$row['Ciudad3'] ?></td>
                            </tr>
                            <tr>
                                <th>Hoteles del paquete</th>
                                <td><?php echo $row1['Hotel_name']." - ".$row2['Hotel_name']." - ".$row3['Hotel_name'] ?></td>
                            <tr>
                                <th>Fecha de salida</th>
                                <td><?php echo $row['Fecha_salida']?></td>
                            </tr>
                            <tr>
                                <th>Fecha de regreso</th>
                                <td><?php echo $row['Fecha_llegada'] ?></td>
                            </tr>
                            <tr>
                                <th>Noches totales</th>
                                <td><?php echo $row['Noches_totales']?></td>
                            </tr>
                            <tr>
                                <th>Paquetes disponibles</th>
                                <td><?php echo $row['Paquetes_dispo'] ?></td>
                            </tr>
                            <tr>
                                <th>Paquetes totales</th>
                                <td><?php echo $row['Paquetes_totales'] ?></td>
                            </tr>
                            <tr>
                                <th>Maximo de personas para el paquete </th>
                                <td><?php echo $row['Personas_max'] ?></td>
                            </tr>
                            <tr>
                                <th>Precio del paquete</th>
                                <td><?php echo $row['Paquete_precio']." $" ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>


                    <!-- añadiendo a carrito-->
                    <form action="compra_paquete.php" method="post">
                        <input type="hidden" name="precio_paquete" value="<?php echo $row['Paquete_precio'] ?>">
                        <input type="hidden" name="id_paquete" value="<?php echo $row['Id_paquete']?>">
                        <input type="hidden" name="username" value="<?php echo $_SESSION['user']?>">

                    
                        <input type="number" name="cantidad" value="0" min="0">

                        <button type="submit" class="btn btn-primary">Comprar</button>
                    </form>

                    <!-- añadiendo a wishlist-->

                    <form action="agregar_wishlist.php" method="post">
                        <input type="hidden" name="id_paquete" value="<?php echo $row['Id_paquete']?>">
                        <input type="hidden" name="username" value="<?php echo $_SESSION['user']?>">
                        <input type="hidden" name="tipo" value="paquete">
                        <button type="submit" class="btn btn-primary">Agregar a la wishlist</button>
                    </form>


                    <!-- Mostrando reseñas del paquete -->
                    <h3 class="text-center">Reseñas del paquete</h3>


                    <?php
                    $id_paquete = $row['Id_paquete'];
                    $name = $row['Paquete_name'];
                    $query = "SELECT * FROM resenas WHERE id_paquete = '$id_paquete'";
                    $result = mysqli_query($conexion, $query);
                    if (mysqli_num_rows($result) > 0){
                        ?>
                        <table class="table">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">usuario</th>
                            <th scope="col">comentario</th>
                            <th scope="col"></th>
                            <th scope="col"></th>

                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 1;
                        while($row = mysqli_fetch_array($result)){
                            ?>
                            <tr>
                            <th scope="row"><?php echo $i ?></th>
                            <td><?php echo $row['username'] ?></td>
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





                </div>
            </div>
        </div>
    </div>

    <?php
    }
    else{
        $query = "SELECT * FROM hotel WHERE Hotel_name = '$name'";
        $result = mysqli_query($conexion, $query);
        $row = mysqli_fetch_array($result);

        ?>
        <div class="card p-5" style="z-index: 0;">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <img src="<?php echo $row['url_name'] ?>" class="img-fluid" alt="Responsive image">
                    </div>
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Nombre del hotel</th>
                                    <td><?php echo $row['Hotel_name'] ?></td>
                                </tr>

                                <tr>
                                    <th>Estrellas</th>
                                    <td><?php echo $row['Hotel_stars']." ⭐️" ?></td>
                                </tr>

                                <tr>
                                    <th>Ubicacion</th>
                                    <td><?php echo $row['Hotel_city'] ?></td>
                                </tr>
                                <tr>
                                    <th>Habitaciones disponibles</th>
                                    <td><?php echo $row['Rooms_dispo'] ?></td>
                                </tr>
                                <tr>
                                    <th>Habitaciones totales</th>
                                    <td><?php echo $row['Rooms_total']?></td>
                                <tr>
                                    <th>Estacionamiento</th>
                                    <td><?php $row['Estacionamiento'] == 1 ? print "Si" : print "No" ?> </td>
                                </tr>

                                <tr>
                                    <th>Piscina</th>
                                    <td><?php $row['Piscina'] == 1 ? print "Si" : print "No" ?></td>
                                </tr>

                                <tr>
                                    <th>Lavanderia</th>
                                    <td><?php  $row['Lavanderia'] == 1 ? print "Si" : print "No" ?></td>
                                </tr>

                                <tr>
                                    <th>Permite animales</th>
                                    <td><?php $row['Pet_friendly'] == 1 ? print "Si" : print "No" ?></td>
                                </tr>

                                <tr>
                                    <th> Servicio de desayunos </th>
                                    <td><?php $row['Desayuno'] == 1 ? print "Si" : print "No" ?></td>
                                </tr>

                                <tr>
                                    <th>Precio</th>
                                    <td><?php echo $row['Hotel_price']." $" ?></td>
                                </tr>
                            </tbody>
                        </table>
                </div>

                    <form action="compra_hotel.php" method="post">
                        <input type="hidden" name="precio_hotel" value="<?php echo $row['Hotel_price'] ?>">
                        <input type="hidden" name="id_hotel" value="<?php echo $row['Id_hotel']?>">
                        <input type="hidden" name="username" value="<?php echo $_SESSION['user']?>">

                        <!-- haz un boton para comprar-->
                        <input type="number" name="cantidad" value="0" min="0">

                        <button type="submit" class="btn btn-primary">Comprar</button>
                    </form>

                        <!-- añadiendo a  whislist-->
                        <form action="agregar_wishlist.php" method="post">
                        <input type="hidden" name="id_hotel" value="<?php echo $row['Id_hotel']?>">
                        <input type="hidden" name="username" value="<?php echo $_SESSION['user']?>">
                        <input type="hidden" name="tipo" value="hotel">
                        <button type="submit" class="btn btn-primary">Agregar a la wishlist</button>
                    </form>

                    <!-- mostrando reseñas-->
                    <?php
                    $id_hotel = $row['Id_hotel'];
                    $name = $row['Hotel_name'];
                    $query = "SELECT * FROM resenas WHERE id_hotel = '$id_hotel'";
                    $result = mysqli_query($conexion, $query);
                    if (mysqli_num_rows($result) > 0){
                        ?>
                        <table class="table">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">usuario</th>
                            <th scope="col">comentario</th>
                            <th scope="col"></th>
                            <th scope="col"></th>

                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 1;
                        while($row = mysqli_fetch_array($result)){
                            ?>
                            <tr>
                            <th scope="row"><?php echo $i ?></th>
                            <td><?php echo $row['username'] ?></td>
                            <td><?php echo $row['resena'] ?></td>
                            <?php
                            if($_SESSION['user'] == $row['username']){
                                ?>
                                <td>
                                    <form action="resenas_hoteles.php" method="post">
                                        <input type="hidden" name="name" value="<?php echo $name?>">
                                        <button type="submit" class="btn btn-primary">Editar</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="eliminar_resena.php" method="post">
                                        <input type="hidden" name="id_resena" value="<?php echo $row['id_resena']?>">
                                        <input type="hidden" name="id_hotel" value="<?php echo $row['id_hotel']?>">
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
                    else{
                        ?>
                        <div class="alert alert-primary" role="alert">
                            No hay reseñas para este hotel
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

        <?php
    }
?>

