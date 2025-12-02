<?php
require "config.php";
require "auth.php";

$id_pedido = $_GET['id'] ?? null;
if (!$id_pedido) die("Pedido no especificado");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $estatus = $_POST['estatus'];
    $stmt = $conn->prepare("UPDATE pedidos SET estatus=? WHERE id_pedido=?");
    $stmt->bind_param("si", $estatus, $id_pedido);
    $stmt->execute();
    $stmt->close();
    header("Location: pedidos_list.php");
    exit;
}


$stmt = $conn->prepare("SELECT estatus FROM pedidos WHERE id_pedido=?");
$stmt->bind_param("i", $id_pedido);
$stmt->execute();
$stmt->bind_result($estatus_actual);
if (!$stmt->fetch()) {
    $stmt->close();
    die("Pedido no encontrado");
}
$stmt->close();

include "header.php";
?>

<h2>Cambiar estatus del pedido #<?php echo $id_pedido; ?></h2>

<form method="post">
    <label>Estatus:</label><br>
    <select name="estatus">
        <option value="SOLICITADO" <?php if($estatus_actual=='SOLICITADO') echo 'selected'; ?>>SOLICITADO</option>
        <option value="CONFIRMADO" <?php if($estatus_actual=='CONFIRMADO') echo 'selected'; ?>>CONFIRMADO</option>
        <option value="ENVIADO" <?php if($estatus_actual=='ENVIADO') echo 'selected'; ?>>ENVIADO</option>
        <option value="RECIBIDO" <?php if($estatus_actual=='RECIBIDO') echo 'selected'; ?>>RECIBIDO</option>
    </select><br><br>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="pedidos_list.php" class="btn">Cancelar</a>
</form>

<?php include "footer.php"; ?>
