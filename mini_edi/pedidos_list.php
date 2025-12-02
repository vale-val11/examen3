<?php
require "config.php";
require "auth.php";
include "header.php";

$sql = "SELECT p.id_pedido, p.fecha_pedido, p.estatus,
               c.nombre AS cliente, pr.nombre AS proveedor
        FROM pedidos p
        JOIN empresas c ON p.id_empresa_cliente = c.id_empresa
        JOIN empresas pr ON p.id_empresa_proveedor = pr.id_empresa
        ORDER BY p.id_pedido DESC";
$result = $conn->query($sql);
?>
<h2>Pedidos</h2>
<a href="pedido_nuevo.php" class="btn btn-primary">+ Nuevo pedido</a>

<table>
    <tr>
        <th>ID</th>
        <th>Fecha</th>
        <th>Cliente</th>
        <th>Proveedor</th>
        <th>Estatus</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id_pedido']; ?></td>
        <td><?php echo $row['fecha_pedido']; ?></td>
        <td><?php echo htmlspecialchars($row['cliente']); ?></td>
        <td><?php echo htmlspecialchars($row['proveedor']); ?></td>
        <td><?php echo htmlspecialchars($row['estatus']); ?></td>
        <td>
            <a class="btn" href="pedido_detalle.php?id=<?php echo $row['id_pedido']; ?>">Detalle</a>
            <a class="btn" href="pedido_cambiar_estatus.php?id=<?php echo $row['id_pedido']; ?>">Cambiar estatus</a>
            <a class="btn btn-danger" href="pedido_delete.php?id=<?php echo $row['id_pedido']; ?>" onclick="return confirm('¿Eliminar pedido?');">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "footer.php"; ?>
