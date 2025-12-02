<?php
require "config.php";
require "auth.php";

$id_pedido = $_GET['id'] ?? null;
if (!$id_pedido) die("Pedido no especificado");


$sql_pedido = "SELECT p.*, c.nombre AS cliente, pr.nombre AS proveedor
        FROM pedidos p
            JOIN empresas c ON p.id_empresa_cliente = c.id_empresa
    JOIN empresas pr ON p.id_empresa_proveedor = pr.id_empresa
WHERE p.id_pedido = ?";

$stmt = $conn->prepare($sql_pedido);
$stmt->bind_param("i", $id_pedido);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$pedido) die("Pedido no encontrado");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id_producto'])) {
    $id_producto = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];

    $stmt = $conn->prepare("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad) VALUES (?,?,?)");
    $stmt->bind_param("iii", $id_pedido, $id_producto, $cantidad);
    $stmt->execute();
    $stmt->close();
}

if (isset($_GET['del_detalle'])) {
    $id_detalle = $_GET['del_detalle'];
    $stmt = $conn->prepare("DELETE FROM detalle_pedido WHERE id_detalle=? AND id_pedido=?");
    $stmt->bind_param("ii", $id_detalle, $id_pedido);
    $stmt->execute();
    $stmt->close();
    header("Location: pedido_detalle.php?id=" . $id_pedido);
    exit;
}

$productos = $conn->query("SELECT id_producto, nombre FROM productos ORDER BY nombre");

$sql_det = "SELECT d.id_detalle, d.cantidad, pr.nombre
            FROM detalle_pedido d
            JOIN productos pr ON d.id_producto = pr.id_producto
            WHERE d.id_pedido = ?";
$stmt = $conn->prepare($sql_det);
$stmt->bind_param("i", $id_pedido);
$stmt->execute();
$detalle = $stmt->get_result();
$stmt->close();

include "header.php";
?>

<h2>Detalle del pedido #<?php echo $pedido['id_pedido']; ?></h2>
<p>
    <strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['cliente']); ?><br>
    <strong>Proveedor:</strong> <?php echo htmlspecialchars($pedido['proveedor']); ?><br>
    <strong>Fecha:</strong> <?php echo $pedido['fecha_pedido']; ?><br>
    <strong>Estatus:</strong> <?php echo $pedido['estatus']; ?>
</p>

<h3>Agregar producto al pedido</h3>
<form method="post">
    <label>Producto:</label><br>
    <select name="id_producto" required>
        <option value="">-- Selecciona producto --</option>
        <?php while($p = $productos->fetch_assoc()): ?>
            <option value="<?php echo $p['id_producto']; ?>">
                <?php echo htmlspecialchars($p['nombre']); ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Cantidad:</label><br>
    <input type="number" name="cantidad" min="1" required><br><br>

    <button type="submit" class="btn btn-primary">Agregar</button>
</form>

<h3>Detalle del pedido</h3>
<table>
    <tr>
        <th>ID Detalle</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Acciones</th>
    </tr>
    <?php while($d = $detalle->fetch_assoc()): ?>
    <tr>
        <td><?php echo $d['id_detalle']; ?></td>
        <td><?php echo htmlspecialchars($d['nombre']); ?></td>
        <td><?php echo $d['cantidad']; ?></td>
        <td>
            <a class="btn btn-danger" href="pedido_detalle.php?id=<?php echo $id_pedido; ?>&del_detalle=<?php echo $d['id_detalle']; ?>" onclick="return confirm('¿Eliminar línea?');">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<p>
    <a href="pedidos_list.php" class="btn">Volver a lista de pedidos</a>
</p>

<?php include "footer.php"; ?>
