<?php require 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventario de Dotación</title>
</head>
<link rel="stylesheet" href="styles.css">

<body>

<h2>Gestión de Inventario</h2>

<div class="centro-formulario">
    <form action="procesar.php" method="POST">

        <label>Producto:</label>
        <input type="text" name="producto" required><br><br>

        <label>Empresa:</label>
        <input type="text" name="empresa" required><br><br>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" required><br><br>

        <label>Movimiento:</label>
        <select name="tipo" required>
            <option value="entrada">Entrada</option>
            <option value="salida">Salida</option>
        </select><br><br>

        <label>Recibe:</label>
        <input type="text" name="recibe" required><br><br>

        <button type="submit">Registrar</button>

    </form>
</div>


<hr>

<h2>Inventario Actual</h2>

<table border="1">
    <tr>
        <th>Producto</th>
        <th>Empresa</th>
        <th>Cantidad</th>
        <th>Último movimiento</th>
        <th>Recibido por</th>
        <th>PDF</th>
    </tr>

    <?php
    // Obtener todos los productos
    $datos = $conexion->query("SELECT * FROM productos");

    while ($fila = $datos->fetch_assoc()) {

        // Obtener último movimiento
        $id = $fila['id'];
        $ult = $conexion->query("
            SELECT fecha, recibe 
            FROM movimientos 
            WHERE producto_id = $id 
            ORDER BY fecha DESC 
            LIMIT 1
        ");

        $um = $ult->fetch_assoc();

        echo "<tr>
                <td>{$fila['producto']}</td>
                <td>{$fila['empresa']}</td>
                <td>{$fila['cantidad']}</td>
                <td>".($um['fecha'] ?? '---')."</td>
                <td>".($um['recibe'] ?? '---')."</td>
                <td>
                    <form action='subir_pdf.php' method='POST' enctype='multipart/form-data'>
                        <input type='hidden' name='id_producto' value='{$fila['id']}'>
                        <input type='file' name='archivo' accept='application/pdf' required>
                        <button type='submit'>Subir</button>
                    </form>";

                    // Si ya tiene PDF, mostrar botón de ver
                    if (!empty($fila['pdf'])) {
                        echo "<a class='ver-pdf' href='pdf/{$fila['pdf']}' target='_blank'>Ver PDF</a>";

                    }

                echo "</td>
              </tr>";
    }
    ?>

</table>

<hr>

<h2>Historial de Movimientos</h2>

<table border="1">
    <tr>
        <th>Producto</th>
        <th>Empresa</th>
        <th>Tipo</th>
        <th>Cantidad</th>
        <th>Recibe</th>
        <th>Fecha</th>
    </tr>

    <?php
   $historial = $conexion->query("
        SELECT m.tipo, m.cantidad, m.recibe, m.fecha, p.producto, p.empresa
        FROM movimientos m
        INNER JOIN productos p ON m.producto_id = p.id
        ORDER BY m.fecha DESC
    ");

    while ($row = $historial->fetch_assoc()) {
        echo "<tr>
                <td>{$row['producto']}</td>
                <td>{$row['empresa']}</td>
                <td>{$row['tipo']}</td>
                <td>{$row['cantidad']}</td>
                <td>{$row['recibe']}</td>
                <td>{$row['fecha']}</td>
              </tr>";
    }
    ?>

</table>

</body>
</html>
