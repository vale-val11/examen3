<?php
require "config.php";
require "auth.php";
include "header.php";
?>




<h1>Inicio de Sistema EDI</h1>
<p>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?>.</p>


<img style="height= 250px; width=250px;" src="img/CECyTE-Aguascalientes.png" alt="">

<ul>
    <li>Gestiona <strong>empresas</strong> (clientes y proveedores).</li>
    <li>Registra <strong>productos</strong>.</li>
    <li>Crea <strong>pedidos</strong> entre cliente y proveedor.</li>
    <li>Agrega <strong>detalle de pedido</strong> (productos y cantidades).</li>
    <li>Registra <strong>envíos</strong> y cambia estatus.</li>
</ul>

<?php include "footer.php"; ?>
