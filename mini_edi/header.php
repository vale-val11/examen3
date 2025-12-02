<?php
if (!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EDI - Logística y programación</title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:0; }
        header { background:#333; color:#fff; padding:10px 20px; }
        nav a { color:#fff; margin-right:15px; text-decoration:none; }
        .container { padding:20px; }
        table { border-collapse: collapse; width:100%; margin-top:10px; }
        th, td { border:1px solid #ccc; padding:8px; text-align:left; }
        th { background:#eee; }
        .btn { display:inline-block; padding:5px 10px; border:1px solid #333; text-decoration:none; margin:2px; font-size:0.9em; }
        .btn-primary { background:#333; color:#fff; }
        .btn-danger { background:#c00; color:#fff; }
        .btn-warning { background:#f90; color:#000; }
    </style>
</head>
<body>
<header>
    <strong>EDI - Logística y programación</strong>
    <?php if (isset($_SESSION['id_usuario'])): ?>
        <nav style="margin-top:5px;">
            <a href="index.php">Inicio</a>
            <a href="empresas_list.php">Empresas</a>
            <a href="productos_list.php">Productos</a>
            <a href="pedidos_list.php">Pedidos</a>
            <a href="envios_list.php">Envíos</a>
            <a href="logout.php">Cerrar sesión (<?php echo htmlspecialchars($_SESSION['nombre']); ?>)</a>
        </nav>
    <?php endif; ?>
</header>
<div class="container">
