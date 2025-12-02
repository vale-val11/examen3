<?php
require "config.php";
require "auth.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_pedido = $_POST['id_pedido'];
    $fecha_envio = $_POST['fecha_envio'];
    $fecha_estimada_entrega = $_POST['fecha_estimada_entrega'] ?: null;
    $transportista = $_POST['transportista'];

    $stmt = $conn->prepare("INSERT INTO envios (id_pedido, fecha_envio, fecha_estimada_entrega, transportista, estatus_envio)
                            VALUES (?,?,?,?, 'EN_TRANSITO')");
    $stmt->bind_param("isss", $id_pedido, $fecha_envio, $fecha_estimada_entrega, $transportista);
    $stmt->execute();
    $stmt->close();

    // Opcional: cambiar estatus del pedido a ENVIADO
    $stmt = $conn->prepare("UPDATE pedidos SET estatus='ENVIADO' WHERE id_pedido=?");
    $stmt->bind_param("i", $id_pedido);
    $stmt->execute();
    $stmt->close();
}

header("Location: envios_list.php");
exit;
