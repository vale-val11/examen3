<?php
$conexion = new mysqli("localhost", "root", "", "practica_login");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>