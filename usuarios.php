<?php
include "conexion.php";


if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conexion->query("DELETE FROM usuarios WHERE id=$id");
    header("Location: usuarios.php");
}


if (isset($_POST['modificar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $conexion->query("UPDATE usuarios SET nombre='$nombre', email='$email' WHERE id=$id");
    header("Location: usuarios.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Usuarios Registrados</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h1>Usuarios Registrados</h1>

<a href="registro.php" class="btn btn-success mb-3">Registrar nuevo</a>
<a href="login.php" class="btn btn-secondary mb-3">Login</a>

<table class="table table-bordered table-striped">
    <tr class="table-dark">
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Eliminar</th>
        <th>Modificar</th>
    </tr>

    <?php
    $consulta = $conexion->query("SELECT * FROM usuarios");

    while ($fila = $consulta->fetch_assoc()) {
        ?>

        <tr>
            <td><?= $fila['id'] ?></td>
            <td><?= $fila['nombre'] ?></td>
            <td><?= $fila['email'] ?></td>

            <td>
                <a class="btn btn-danger btn-sm"
                    href="usuarios.php?eliminar=<?= $fila['id'] ?>"
                    onclick="return confirm('¿Eliminar usuario?')">
                    Eliminar
                </a>
            </td>

            <td>
                <form method="POST" class="d-flex gap-1">

                    <input type="hidden" name="id" value="<?= $fila['id'] ?>">

                    <input class="form-control form-control-sm"
                           type="text" name="nombre"
                           value="<?= $fila['nombre'] ?>" required>

                    <input class="form-control form-control-sm"
                           type="email" name="email"
                           value="<?= $fila['email'] ?>" required>

                    <button class="btn btn-warning btn-sm" type="submit" name="modificar">
                        Guardar
                    </button>

                </form>
            </td>
        </tr>

    <?php } ?>

</table>

</body>
</html>