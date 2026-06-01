<?php
include("conexion.php");

$id_cliente = $_POST['id_cliente'];
$tipo_pago = $_POST['tipo_pago'];
// Recibimos el texto JSON con los múltiples productos
$carrito_json = $_POST['carrito_json'];
$productos_comprados = json_decode($carrito_json, true);

// 1. PASO: Registrar al cliente si es completamente nuevo
if ($id_cliente === "nuevo") {
    $nombre_nuevo = $_POST['nombre_nuevo'];
    $nit_nuevo = $_POST['nit_nuevo'];
    $conexion->query("INSERT INTO clientes (nombre_cliente, nit) VALUES ('$nombre_nuevo', '$nit_nuevo')");
    $id_cliente = $conexion->insert_id;
}

// 2. PASO: Calcular el total general sumando los subtotales del listado
$total_general_venta = 0;
foreach ($productos_comprados as $item) {
    $total_general_venta += floatval($item['subtotal']);
}

// 3. PASO: Registrar el encabezado general de la Venta (Una sola factura)
$conexion->query("INSERT INTO ventas (id_cliente, tipo_pago, total) VALUES ($id_cliente, '$tipo_pago', $total_general_venta)");
$id_venta = $conexion->insert_id;

// 4. PASO: Ciclo inteligente para procesar cada producto uno por uno en la Base de Datos
foreach ($productos_comprados as $item) {
    $id_prod = $item['id_producto'];
    $cant_vender = intval($item['cantidad']);
    $precio_unid = floatval($item['precio']);

    // A) Consultamos el stock actual en bodega para rebajarlo
    $consulta_prod = $conexion->query("SELECT stock_actual FROM productos WHERE id_producto = $id_prod");
    $prod_db = $consulta_prod->fetch_assoc();
    
    // B) Calculamos el nuevo stock restando la venta actual (Kardex)
    $nuevo_stock = $prod_db['stock_actual'] - $cant_vender;
    $conexion->query("UPDATE productos SET stock_actual = $nuevo_stock WHERE id_producto = $id_prod");

    // C) Insertamos el renglón correspondiente en los detalles de la venta
    $conexion->query("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_venta) VALUES ($id_venta, $id_prod, $cant_vender, $precio_unid)");
}

// Jalamos los datos del cliente para pintarlos en el comprobante final
$consulta_cli = $conexion->query("SELECT nombre_cliente, nit FROM clientes WHERE id_cliente = $id_cliente");
$cli = $consulta_cli->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Venta - POS Retail</title>
    <style>
        .ticket { max-width: 320px; background: #fff; padding: 20px; border: 1px dashed #000; font-family: 'Courier New', Courier, monospace; margin: 20px auto; }
        .text-center { text-align: center; }
        .header { margin-bottom: 15px; }
        .totals { margin-top: 15px; font-weight: bold; border-top: 1px dashed #000; padding-top: 5px; }
        .btn-print { display: block; width: 100%; text-align: center; background: #007bff; color: white; padding: 10px; border-radius: 4px; text-decoration: none; margin-top: 20px; font-family: Arial, sans-serif; font-weight: bold; }
    </style>
</head>
<body>

<div class="ticket">
    <div class="header text-center">
        <h2>POS RETAIL S.A.</h2>
        <p>Análisis de Sistemas I<br>Proyecto Universidad</p>
        <p>================================</p>
        <p><strong>COMPROBANTE DE VENTA #<?php echo $id_venta; ?></strong></p>
        <p>Fecha: <?php echo date("Y-m-d H:i:s"); ?></p>
        <p>================================</p>
    </div>

    <div class="content">
        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($cli['nombre_cliente']); ?></p>
        <p><strong>NIT:</strong> <?php echo htmlspecialchars($cli['nit']); ?></p>
        <p><strong>Condición:</strong> <?php echo $tipo_pago; ?></p>
        <p>--------------------------------</p>
        <p><strong>Detalle de Artículos:</strong></p>
        
        <?php foreach ($productos_comprados as $item): ?>
            <p><?php echo $item['cantidad']; ?>x <?php echo htmlspecialchars($item['nombre']); ?><br>
               Precio U: Q<?php echo number_format($item['precio'], 2); ?> | Subt: Q<?php echo number_format($item['subtotal'], 2); ?></p>
        <?php endforeach; ?>
        
        <p>--------------------------------</p>
    </div>

    <div class="totals">
        <p>TOTAL COMPRA: Q<?php echo number_format($total_general_venta, 2); ?></p>
    </div>

    <div class="text-center" style="margin-top: 20px; font-size: 12px;">
        <p>¡Gracias por su preferencia!</p>
        <p>Alimentando el Kardex en Línea</p>
    </div>
</div>

<div style="text-align: center;">
    <a href="ventas.php" class="btn-print" style="max-width: 280px; margin: 0 auto;">Realizar Nueva Venta</a>
</div>

</body>
</html>