<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

$id = $_SESSION["usuario_id"];

$sql = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();

$usuario = $sql->get_result()->fetch_assoc();
?>

<h2>Perfil de Usuario</h2>

<p>
Nombre:
<?php echo $usuario["nombre"]; ?>
</p>

<p>
Correo:
<?php echo $usuario["correo"]; ?>
</p>

<p>
Cédula:
<?php echo $usuario["cedula"]; ?>
</p>

<h3>Actualizar datos</h3>

<form action="actualizar_perfil.php" method="POST">
    Nombre:<br>
    <input type="text" name="nombre" value="<?php echo $usuario["nombre"]; ?>"><br><br>

    Correo:<br>
    <input type="email" name="correo" value="<?php echo $usuario["correo"]; ?>"><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>

<a href="cambiar_password.php">
Cambiar contraseña
</a>

<br><br>

<a href="logout.php">
Cerrar sesión
</a>