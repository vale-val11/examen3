<?php
require "config.php";
require "auth.php";
include "header.php";

$result = $conn->query("SELECT * FROM empresas ORDER BY nombre");
?>
<h2>Empresas</h2>
<a href="empresas_form.php" class="btn btn-primary">+ Nueva empresa</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Tipo</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id_empresa']; ?></td>
        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
        <td><?php echo htmlspecialchars($row['tipo']); ?></td>
        <td>
            <a class="btn btn-warning" href="empresas_form.php?id=<?php echo $row['id_empresa']; ?>">Editar</a>
            <a class="btn btn-danger" href="empresas_delete.php?id=<?php echo $row['id_empresa']; ?>" onclick="return confirm('¿Eliminar empresa?');">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "footer.php"; ?>
