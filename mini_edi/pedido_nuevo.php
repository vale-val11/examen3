<?php
require "config.php";
require "auth.php";


$clientes = $conn->query("SELECT id_empresa, nombre FROM empresas WHERE tipo='cliente' ORDER BY nombre");
$proveedores = $conn->query("SELECT id_empresa, nombre FROM empresas WHERE tipo='proveedor' ORDER BY nombre");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_cliente = $_POST['id_cliente'];
    $id_proveedor = $_POST['id_proveedor'];
    $fecha_pedido = $_POST['fecha_pedido'];

    $stmt = $conn->prepare("INSERT INTO pedidos (id_empresa_cliente, id_empresa_proveedor, fecha_pedido, estatus) VALUES (?,?,?, 'SOLICITADO')");
    $stmt->bind_param("iis", $id_cliente, $id_proveedor, $fecha_pedido);
    $stmt->execute();
    $id_pedido = $stmt->insert_id;
    $stmt->close();

    header("Location: pedido_detalle.php?id=" . $id_pedido);
    exit;
}

include "header.php";
?>

<h2>Nuevo pedido</h2>

<form method="post">
    <label>Cliente:</label><br>
    <select name="id_cliente" required>
        <option value="">-- Selecciona cliente --</option>
        <?php while($c = $clientes->fetch_assoc()): ?>
            <option value="<?php echo $c['id_empresa']; ?>">
                <?php echo htmlspecialchars($c['nombre']); ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Proveedor:</label><br>
    <select name="id_proveedor" required>
        <option value="">-- Selecciona proveedor --</option>
        <?php while($p = $proveedores->fetch_assoc()): ?>
            <option value="<?php echo $p['id_empresa']; ?>">
                <?php echo htmlspecialchars($p['nombre']); ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Fecha del pedido:</label><br>
    <input type="date" name="fecha_pedido" value="<?php echo date('Y-m-d'); ?>" required><br><br>

    <button type="submit" class="btn btn-primary">Crear pedido</button>
    <a href="pedidos_list.php" class="btn">Cancelar</a>
</form>

<?php include "footer.php"; ?>
