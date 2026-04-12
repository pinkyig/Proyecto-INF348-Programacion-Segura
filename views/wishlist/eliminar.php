<?php
session_start();
include('../InicioyRegistro/conexion.php');

$user = $_SESSION['user'];

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Verificar si el ID del paquete o del hotel pertenece al usuario
    $query = "SELECT * FROM wishlist WHERE username = '$user' AND (id_paquete = $id OR id_hotel = $id)";
    $resultado = mysqli_query($conexion, $query);

    if (mysqli_num_rows($resultado) > 0) {
        // Eliminar el elemento de la wishlist
        $query = "DELETE FROM wishlist WHERE username = '$user' AND (id_paquete = $id OR id_hotel = $id)";
        mysqli_query($conexion, $query);

        echo "Elemento eliminado correctamente.";

        // Redireccionar a la página de la wishlist actualizada
        header("Location: mostrar_wishlist.php");
        exit();
    } else {
        echo "No se encontró el elemento en la wishlist.";
    }
} else {
    echo "ID inválido.";
}
?>
