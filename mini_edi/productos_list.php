<?php
require "config.php";
require "auth.php";
include "header.php";

$result = $conn->query("SELECT * FROM productos ORDER BY nombre");
?>
<h2>Productos</h2>
<a href="productos_form.php" class="btn btn-primary">+ Nuevo producto</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>SKU</th>
        <th>Unidad</th>
        <th>Precio</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id_producto']; ?></td>
        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
        <td><?php echo htmlspecialchars($row['sku']); ?></td>
        <td><?php echo htmlspecialchars($row['unidad']); ?></td>
        <td><?php echo number_format($row['precio'], 2); ?></td>
        <td>
            <a class="btn btn-warning" href="productos_form.php?id=<?php echo $row['id_producto']; ?>">Editar</a>
            <a class="btn btn-danger" href="productos_delete.php?id=<?php echo $row['id_producto']; ?>" onclick="return confirm('¿Eliminar producto?');">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "footer.php"; ?>