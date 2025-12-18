<?php
$conexion = new mysqli("localhost", "root", "", "imventario_dotacion");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
