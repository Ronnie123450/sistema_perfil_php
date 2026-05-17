<?php
session_start();
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST["correo"];
    $password = $_POST["password"];

    $sql = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $sql->bind_param("s", $correo);
    $sql->execute();

    $resultado = $sql->get_result();

    if ($resultado->num_rows == 1) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($password, $usuario["password"])) {
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["nombre"] = $usuario["nombre"];

            header("Location: perfil.php");
            exit;
        } else {
            echo "Contraseña incorrecta.";
        }

    } else {
        echo "Usuario no encontrado.";
    }
}
?>

<h2>Login</h2>

<form method="POST">
    Correo:<br>
    <input type="email" name="correo"><br><br>

    Contraseña:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Ingresar</button>
</form>