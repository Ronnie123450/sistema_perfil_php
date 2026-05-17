<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cedula = $_POST["cedula"];
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $password = $_POST["password"];

    if (empty($cedula) || empty($nombre) || empty($correo) || empty($password)) {
        echo "Todos los campos son obligatorios.";
        exit;
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "El correo no es válido.";
        exit;
    }

    $verificar = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $verificar->bind_param("s", $correo);
    $verificar->execute();
    $resultado = $verificar->get_result();

    if ($resultado->num_rows > 0) {
        echo "Este correo ya está registrado.";
        exit;
    }

    $password_segura = password_hash($password, PASSWORD_DEFAULT);

    $guardar = $conn->prepare("INSERT INTO usuarios (cedula, nombre, correo, password) VALUES (?, ?, ?, ?)");
    $guardar->bind_param("ssss", $cedula, $nombre, $correo, $password_segura);

    if ($guardar->execute()) {
        echo "Usuario registrado correctamente.";
        echo "<br><a href='login.php'>Ir al login</a>";
    } else {
        echo "Error al registrar usuario.";
    }
}
?>

<h2>Registro de Usuario</h2>

<form method="POST">
    Cédula:<br>
    <input type="text" name="cedula"><br><br>

    Nombre:<br>
    <input type="text" name="nombre"><br><br>

    Correo:<br>
    <input type="email" name="correo"><br><br>

    Contraseña:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Registrarse</button>
</form>