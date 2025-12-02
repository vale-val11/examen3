<?php
require "config.php";
require "auth.php";

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM pedidos WHERE id_pedido=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header("Location: pedidos_list.php");
exit;
