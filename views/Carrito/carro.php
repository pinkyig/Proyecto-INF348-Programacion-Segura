<?php
session_start();
include('../InicioyRegistro/conexion.php');


// $user = $_SESSION['user'];

// $total_paq=0;
// $total_hotel=0;


// echo "Paketes compraos: <br>";
// //obtentiendo datos de la tabla de compras de paquetes
// $query = "SELECT * FROM compras_paq WHERE username = '$user'";
// $resultado = mysqli_query($conexion, $query);
//     if (mysqli_num_rows($resultado) > 0) {
//         while ($row = mysqli_fetch_array($resultado)) {
//             echo "id paquete: ".$row['id_paquete']." fecha de compra: ".$row['fecha_compra']." cantidad de paquetes: ".$row['cant_paquetes']." precio total: ".$row['precio_total']."<br>";
//             $total_paq = $total_paq + $row['precio_total'];
//         }
//     }else{
//         echo "no hay compras de paquetes";
//     }



// echo "OTELE KOMPRAOS: <br>";
// //obtentiendo datos de la tabla de compras de hoteles
// $query = "SELECT * FROM compras_hotel WHERE username = '$user'";
// $resultado = mysqli_query($conexion, $query);
//     if (mysqli_num_rows($resultado) > 0) {
//         while ($row = mysqli_fetch_array($resultado)) {
//             echo "id hotel: ".$row['id_hotel']." fecha de compra: ".$row['fecha_comprah']." cantidad de noches: ".$row['cant_noches']." precio total: ".$row['precio_totalh']."<br>";
//             $total_hotel = $total_hotel + $row['precio_totalh'];
//         }
//     }else{
//         echo "no hay compras de hoteles";
//     }


//     $total_final = $total_paq + $total_hotel;
//     echo "lo k teni q pagaaar: ".$total_final."<br>";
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

<!-- Incico del header-->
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
            <li><a href="../wishlist/mostrar_wishlist.php">Mi wishlist</a></li>  
            <li><a href="../InicioyRegistro/cerrar_sesion.php">Cerrar sesion</a></li>
        </ul>
    </nav>
</header>
<!-- Fin del header-->



<!-- Paquetes en carrito -->
<div class="container-fluid px-4">
<h1 class="mt-4"></h1>
    <div class="row">
        <div class="col-xl-12 col-md-12">
            <div class="card bg-dark text-white mb-4">
                <div class="card-body">Paquetes en carrito</div>
                <?php

                $user = $_SESSION['user'];
                $total_paq=0;
            
                
                $query = "SELECT * FROM compras_paq WHERE username = '$user'";
                $resultado = mysqli_query($conexion, $query);
                if (mysqli_num_rows($resultado) > 0) {
                ?>
                    <table class="table table-dark ">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">Nombre del paquete</th>
                            <th scope="col">Fecha de compra</th>
                            <th scope="col">cantidad</th>
                                <th scope="col">precio</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php
                                while ($row = mysqli_fetch_array($resultado)) {
                                    $query2 = "SELECT Paquete_name FROM paquetes WHERE Id_paquete = ".$row['id_paquete'];
                                    $resultado2 = mysqli_query($conexion, $query2);
                                    $row2 = mysqli_fetch_array($resultado2);
                                    
                                    echo "<tr>";
                                    echo "<th scope='row'>".$row['id_paquete']."</th>";
                                    echo "<td>".$row2['Paquete_name']."</td>";
                                    echo "<td>".$row['fecha_compra']."</td>";
                                    echo "<td>".$row['cant_paquetes']."</td>";
                                    echo "<td>".$row['precio_total']."</td>";
                                    echo "<td><a href='../paquetes/eliminar_compra.php?id=".$row2['Paquete_name']."'><button type='button' class='btn btn-danger'>Eliminar</button></a></td>";
                                    echo "</tr>";
                                    $total_paq = $total_paq + $row['precio_total'];
                                }


                        ?>
                        <!-- mostrado precio total paquetes-->
                        <tr>
                            <th scope="row"></th>
                            <td></td>
                            <td></td>
                            <td colspan="2"><?php echo "Precio total paquetes: ".$total_paq; ?></td>

                        </tbody>
                    </table>
                <?php
                } else {
                    echo "no hay compras de paquetes";
                }
                ?>



             <div class="card-body">Hoteles en carrito</div>
                <?php
                $query = "SELECT * FROM compras_hotel WHERE username = '$user'";
                $resultado = mysqli_query($conexion, $query);
                if (mysqli_num_rows($resultado) > 0) {
                ?>
                    <table class="table table-dark">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nombre del hotel</th>
                        <th scope="col">Fecha de compra</th>
                        <th scope="col">cantidad</th>
                            <th scope="col">precio</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                    session_start();
                    include('../InicioyRegistro/conexion.php');

                    $user = $_SESSION['user'];
                    $total_hotel=0;

                            while ($row = mysqli_fetch_array($resultado)) {
                                $query2 = "SELECT Hotel_name FROM hotel WHERE Id_hotel = ".$row['id_hotel'];
                                $resultado2 = mysqli_query($conexion, $query2);
                                $row2 = mysqli_fetch_array($resultado2);
                                
                                echo "<tr>";
                                echo "<th scope='row'>".$row['id_hotel']."</th>";
                                echo "<td>".$row2['Hotel_name']."</td>";
                                echo "<td>".$row['fecha_comprah']."</td>";
                                echo "<td>".$row['cant_noches']."</td>";
                                echo "<td>".$row['precio_totalh']."</td>";
                                echo "<td><a href='../paquetes/eliminar_compra.php?id=".$row2['Hotel_name']."'><button type='button' class='btn btn-danger'>Eliminar</button></a></td>";
                                echo "</tr>";
                                $total_hotel = $total_hotel + $row['precio_totalh'];
                            }
                    ?>
                    <!-- mostrado precio total hoteles-->
                    <tr>
                        <th scope="row"></th>
                        <td></td>
                        <td></td>
                        <td colspan="2"><?php echo "Precio total hoteles: ".$total_hotel; ?></td>

                    </tbody>
                </table>
            <?php
                }else{
                    echo "   no hay compras de hoteles";
                }
            ?>
            <!-- precio total -->
            <div class="card-body">Detalles</div>
                <table class="table table-dark table-striped-columns table-bordered border-light">
    
                    <tbody>
                    <tr>
                    <?php
                    $total=0;
                    $neto = $total_hotel + $total_paq;

                    echo "<td colspan='3'>Precio neto: ".$neto."</td>";
                    

                    //si el usuario tiene 1 en descuento se le aplica el descuento del 10%
                    $sql = "SELECT descuento FROM usuarios WHERE user = '$user'";
                    $resultado = mysqli_query($conexion, $sql);
                    $row = mysqli_fetch_array($resultado);
                    if($row['descuento'] == 1){
                        $total = $neto - ($neto * 0.1);
                        echo "<td colspan='3'>Descuento: 10%</td>";
                        echo "<td colspan='3'>Precio total: ".$total."</td>";
                    }else{
                        echo "<td colspan='3'>Descuento: 0%</td>";
                        echo "<td colspan='3'>Precio total: ".$neto."</td>";
                    }

                    ?>
                    </tr>
    
                    </tbody>
                </table>

                <!-- boton de compra -->
                <div class="card-body">
                    <a href="../Home/home.php"><button type="button" class="btn btn-success">Comprar</button></a>
                </div>






    
                </div>
            </div>
        </div>
    </div>            

    
</body>
</html>