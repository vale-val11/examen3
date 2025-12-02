<?php
require "config.php";
require "auth.php";
include "header.php";

$sql = "SELECT e.id_envio, e.fecha_envio, e.fecha_estimada_entrega, e.transportista, e.estatus_envio,
               p.id_pedido
        FROM envios e
        JOIN pedidos p ON e.id_pedido = p.id_pedido
        ORDER BY e.id_envio DESC";
$result = $conn->query($sql);

$pedidos = $conn->query("SELECT id_pedido FROM pedidos ORDER BY id_pedido DESC");
?>
<h2>Envíos</h2>

<h3>Registrar nuevo envío</h3>
<form method="post" action="envio_nuevo.php">
    <label>Pedido:</label><br>
    <select name="id_pedido" required>
        <option value="">-- Selecciona pedido --</option>
        <?php while($p = $pedidos->fetch_assoc()): ?>
            <option value="<?php echo $p['id_pedido']; ?>">
                Pedido #<?php echo $p['id_pedido']; ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Fecha envío:</label><br>
    <input type="date" name="fecha_envio" value="<?php echo date('Y-m-d'); ?>" required><br><br>

    <label>Fecha estimada entrega:</label><br>
    <input type="date" name="fecha_estimada_entrega"><br><br>

    <label>Transportista:</label><br>
    <input type="text" name="transportista"><br><br>

    <button type="submit" class="btn btn-primary">Registrar envío</button>
</form>

<h3>Lista de envíos</h3>
<table>
    <tr>
        <th>ID Envío</th>
        <th>Pedido</th>
        <th>Fecha envío</th>
        <th>Fecha estimada entrega</th>
        <th>Transportista</th>
        <th>Estatus envío</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id_envio']; ?></td>
        <td>#<?php echo $row['id_pedido']; ?></td>
        <td><?php echo $row['fecha_envio']; ?></td>
        <td><?php echo $row['fecha_estimada_entrega']; ?></td>
        <td><?php echo htmlspecialchars($row['transportista']); ?></td>
        <td><?php echo htmlspecialchars($row['estatus_envio']); ?></td>
        <td>
            <a class="btn btn-danger" href="envio_delete.php?id=<?php echo $row['id_envio']; ?>" onclick="return confirm('¿Eliminar envío?');">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "footer.php"; ?>
