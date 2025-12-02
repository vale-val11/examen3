<?php
$conexion = new mysqli("localhost", "root", "", "practica_login");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>




<?php
include "conexion.php";   

if (isset($_POST['registrar'])) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $insert = "INSERT INTO usuarios(nombre,email,password) VALUES ('$nombre','$email','$password')";
    $conexion->query($insert);

    echo "<script>alert('Usuario registrado correctamente');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>

<h1>Registro</h1>

<form method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>

    <input type="submit" name="registrar" value="Registrar">
</form>

<br>
<a href="login.php">Regresar al login</a><br>
<a href="usuarios.php">Usuarios registrados</a>

</body>
</html>