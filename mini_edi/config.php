<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "mini_edi";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
