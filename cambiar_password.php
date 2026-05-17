<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

$id = $_SESSION["usuario_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $actual = $_POST["actual"];
    $nueva = $_POST["nueva"];
    $confirmar = $_POST["confirmar"];

    if (empty($actual) || empty($nueva) || empty($confirmar)) {
        echo "Todos los campos son obligatorios.";
        exit;
    }

    if ($nueva != $confirmar) {
        echo "Las nuevas contraseñas no coinciden.";
        exit;
    }

    $sql = $conn->prepare("SELECT password FROM usuarios WHERE id = ?");
    $sql->bind_param("i", $id);
    $sql->execute();

    $usuario = $sql->get_result()->fetch_assoc();

    if (password_verify($actual, $usuario["password"])) {

        $nuevo_hash = password_hash($nueva, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        $update->bind_param("si", $nuevo_hash, $id);

        if ($update->execute()) {
            echo "Contraseña actualizada correctamente.";
            echo "<br><a href='perfil.php'>Volver al perfil</a>";
        }

    } else {

        echo "La contraseña actual es incorrecta.";

    }
}
?>

<h2>Cambiar contraseña</h2>

<form method="POST">

Contraseña actual:<br>
<input type="password" name="actual"><br><br>

Nueva contraseña:<br>
<input type="password" name="nueva"><br><br>

Confirmar nueva contraseña:<br>
<input type="password" name="confirmar"><br><br>

<button type="submit">
Cambiar contraseña
</button>

</form>