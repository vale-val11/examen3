<?php
require "config.php";
require "auth.php";

$id = $_GET['id'] ?? null;
$nombre = "";
$tipo = "cliente";

if ($id) {
    $stmt = $conn->prepare("SELECT nombre, tipo FROM empresas WHERE id_empresa = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($nombre, $tipo);
    if (!$stmt->fetch()) {
        $stmt->close();
        die("Empresa no encontrada");
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $tipo = $_POST['tipo'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE empresas SET nombre=?, tipo=? WHERE id_empresa=?");
        $stmt->bind_param("ssi", $nombre, $tipo, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO empresas (nombre, tipo) VALUES (?, ?)");
        $stmt->bind_param("ss", $nombre, $tipo);
    }
    $stmt->execute();
    $stmt->close();
    header("Location: empresas_list.php");
    exit;
}

include "header.php";
?>

<h2><?php echo $id ? "Editar empresa" : "Nueva empresa"; ?></h2>

<form method="post">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required value="<?php echo htmlspecialchars($nombre); ?>"><br><br>

    <label>Tipo:</label><br>
    <select name="tipo">
        <option value="cliente" <?php if($tipo=="cliente") echo "selected"; ?>>Cliente</option>
        <option value="proveedor" <?php if($tipo=="proveedor") echo "selected"; ?>>Proveedor</option>
    </select><br><br>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="empresas_list.php" class="btn">Cancelar</a>
</form>

<?php include "footer.php"; ?>
