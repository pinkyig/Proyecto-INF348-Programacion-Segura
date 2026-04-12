<?php
session_start();
include("../InicioyRegistro/conexion.php");

$id_paquete = isset($_POST['id_paquete']) ? $_POST['id_paquete'] : null;
$id_hotel = isset($_POST['id_hotel']) ? $_POST['id_hotel'] : null;
$username = $_POST['username'];
$tipo = $_POST['tipo'];

// Verificar si el paquete o hotel ya está en la wishlist del usuario
$query = "SELECT * FROM wishlist WHERE username = '$username'";
if ($tipo === 'paquete' && isset($id_paquete)) {
    $query .= " AND id_paquete = '$id_paquete'";
} elseif ($tipo === 'hotel' && isset($id_hotel)) {
    $query .= " AND id_hotel = '$id_hotel'";
}

$resultado = mysqli_query($conexion, $query);

if (mysqli_num_rows($resultado) > 0) {
    // El paquete o hotel ya está en la wishlist, redirigir al usuario sin agregarlo nuevamente
    header("Location: ../Home/home.php");
} else {
    // El paquete o hotel no está en la wishlist, agregarlo
    if ($tipo === 'paquete' && isset($id_paquete)) {
        $query = "INSERT INTO wishlist (id_paquete, username) VALUES ('$id_paquete', '$username')";
    } elseif ($tipo === 'hotel' && isset($id_hotel)) {
        $query = "INSERT INTO wishlist (id_hotel, username) VALUES ('$id_hotel', '$username')";
    }

    $resultado = mysqli_query($conexion, $query);

    if ($resultado) {
        header("Location: ../Home/home.php");
    } else {
        // Manejo de error en caso de fallo al agregar el paquete o hotel a la wishlist
        echo "Error al agregar el paquete o hotel a la wishlist";
    }
}
?>
