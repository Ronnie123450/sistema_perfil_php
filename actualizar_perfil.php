<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

$id = $_SESSION["usuario_id"];
$nombre = $_POST["nombre"];
$correo = $_POST["correo"];

if (empty($nombre) || empty($correo)) {
    echo "Nombre y correo son obligatorios.";
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo "Correo no válido.";
    exit;
}

$sql = $conn->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
$sql->bind_param("ssi", $nombre, $correo, $id);

if ($sql->execute()) {
    echo "Perfil actualizado correctamente.";
    echo "<br><a href='perfil.php'>Volver al perfil</a>";
} else {
    echo "Error al actualizar.";
}
?>