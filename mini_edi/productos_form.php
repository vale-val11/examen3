<?php
require "config.php";
require "auth.php";

$id = $_GET['id'] ?? null;
$nombre = $sku = $unidad = "";
$precio = 0;

if ($id) {
    $stmt = $conn->prepare("SELECT nombre, sku, unidad, precio FROM productos WHERE id_producto=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($nombre, $sku, $unidad, $precio);
    if (!$stmt->fetch()) {
        $stmt->close();
        die("Producto no encontrado");
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $sku = $_POST['sku'];
    $unidad = $_POST['unidad'];
    $precio = $_POST['precio'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE productos SET nombre=?, sku=?, unidad=?, precio=? WHERE id_producto=?");
        $stmt->bind_param("sssdi", $nombre, $sku, $unidad, $precio, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO productos (nombre, sku, unidad, precio) VALUES (?,?,?,?)");
        $stmt->bind_param("sssd", $nombre, $sku, $unidad, $precio);
    }
    $stmt->execute();
    $stmt->close();
    header("Location: productos_list.php");
    exit;
}

include "header.php";
?>

<h2><?php echo $id ? "Editar producto" : "Nuevo producto"; ?></h2>

<form method="post">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required value="<?php echo htmlspecialchars($nombre); ?>"><br><br>

    <label>SKU:</label><br>
    <input type="text" name="sku" value="<?php echo htmlspecialchars($sku); ?>"><br><br>

    <label>Unidad:</label><br>
    <input type="text" name="unidad" value="<?php echo htmlspecialchars($unidad); ?>"><br><br>

    <label>Precio:</label><br>
    <input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($precio); ?>"><br><br>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="productos_list.php" class="btn">Cancelar</a>
</form>

<?php include "footer.php"; ?>
