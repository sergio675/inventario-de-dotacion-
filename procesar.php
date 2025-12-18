<?php
require 'db.php';

$producto = $_POST['producto'];
$empresa = $_POST['empresa'];
$cantidad = intval($_POST['cantidad']);
$tipo = $_POST['tipo'];
$recibe = $_POST['recibe'];

// Buscar si existe el producto
$buscar = $conexion->prepare("SELECT id, cantidad FROM productos WHERE producto=? AND empresa=?");
$buscar->bind_param("ss", $producto, $empresa);
$buscar->execute();
$buscar->store_result();

if ($buscar->num_rows > 0) {

    $buscar->bind_result($id_producto, $cantidad_actual);
    $buscar->fetch();

    if ($tipo == "entrada") {
        $nuevo_stock = $cantidad_actual + $cantidad;
    } else {
        if ($cantidad > $cantidad_actual) {
            die("ERROR: No hay suficiente stock para retirar esa cantidad.");
        }
        $nuevo_stock = $cantidad_actual - $cantidad;
    }

    $actualizar = $conexion->prepare("UPDATE productos SET cantidad=? WHERE id=?");
    $actualizar->bind_param("ii", $nuevo_stock, $id_producto);
    $actualizar->execute();

} else {

    if ($tipo == "salida") {
        die("ERROR: No puedes retirar un producto que no existe.");
    }

    $insertar = $conexion->prepare("INSERT INTO productos (producto, empresa, cantidad) VALUES (?, ?, ?)");
    $insertar->bind_param("ssi", $producto, $empresa, $cantidad);
    $insertar->execute();

    $id_producto = $insertar->insert_id;
}

$mov = $conexion->prepare("
    INSERT INTO movimientos (producto_id, tipo, cantidad, recibe)
    VALUES (?, ?, ?, ?)
");
$mov->bind_param("isis", $id_producto, $tipo, $cantidad, $recibe);
$mov->execute();

header("Location: index.php");
exit;
?>
