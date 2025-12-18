<?php
require 'db.php';

$id = $_POST['id_producto'];

if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] != 0) {
    die("Error al subir el archivo");
}

$nombreOriginal = $_FILES['archivo']['name'];
$extension = pathinfo($nombreOriginal, PATHINFO_EXTENSION);

if (strtolower($extension) != "pdf") {
    die("Solo se permiten PDF");
}

$nombreNuevo = "producto_" . $id . "_" . time() . ".pdf";

$ruta = "pdf/" . $nombreNuevo;

if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta)) {

    $sql = $conexion->prepare("UPDATE productos SET pdf=? WHERE id=?");
    $sql->bind_param("si", $nombreNuevo, $id);
    $sql->execute();

    header("Location: index.php");
    exit;

} else {
    echo "Error al guardar el archivo";
}
?>

