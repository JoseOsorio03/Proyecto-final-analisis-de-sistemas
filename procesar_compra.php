<?php
include("conexion.php");

$id_proveedor = $_POST['id_proveedor'];
$tipo_pago = $_POST['tipo_pago'];
$nombre_producto = $_POST['nombre_producto'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$cantidad = $_POST['cantidad'];
$total_factura = $precio_compra * $cantidad;

// --- LÓGICA DE NUEVO PROVEEDOR: Evita duplicados revisando si ya existe el nombre ---
if ($id_proveedor === "nuevo") {
    $nombre_prov_nuevo = $_POST['nombre_prov_nuevo'];
    $telefono_prov_nuevo = $_POST['telefono_prov_nuevo'];
    
    // Buscamos si ya existe un proveedor con ese mismo nombre exacto
    $buscar_prov = $conexion->query("SELECT id_proveedor FROM proveedores WHERE nombre_proveedor = '$nombre_prov_nuevo'");
    
    if ($buscar_prov->num_rows > 0) {
        // Si ya existe, jalamos su ID viejo para no duplicarlo
        $prov_existente = $buscar_prov->fetch_assoc();
        $id_proveedor = $prov_existente['id_proveedor'];
    } else {
        // Si no existe, lo insertamos como uno completamente nuevo
        $conexion->query("INSERT INTO proveedores (nombre_proveedor, telefono) VALUES ('$nombre_prov_nuevo', '$telefono_prov_nuevo')");
        $id_proveedor = $conexion->insert_id;
    }
}
// ---------------------------------------------------------------------------------------
// ---------------------------------------------------------------------------------------

// 1. PASO: Verificar si el producto ya existe en la base de datos
$buscar_prod = $conexion->query("SELECT * FROM productos WHERE nombre = '$nombre_producto'");

if ($buscar_prod->num_rows > 0) {
    $prod = $buscar_prod->fetch_assoc();
    $id_producto = $prod['id_producto'];
    $nuevo_stock = $prod['stock_actual'] + $cantidad;
    $conexion->query("UPDATE productos SET stock_actual = $nuevo_stock, precio_venta = $precio_venta WHERE id_producto = $id_producto");
} else {
    $conexion->query("INSERT INTO productos (nombre, precio_venta, stock_actual) VALUES ('$nombre_producto', $precio_venta, $cantidad)");
    $id_producto = $conexion->insert_id;
}

// 2. PASO: Insertar el encabezado de la Compra
$conexion->query("INSERT INTO compras (id_proveedor, tipo_pago, total) VALUES ($id_proveedor, '$tipo_pago', $total_factura)");
$id_compra = $conexion->insert_id;

// 3. PASO: Insertar el detalle de la compra usando el nombre correcto de la columna
$conexion->query("INSERT INTO detalle_compras (id_compra, id_producto, cantidad, precio_compra, es_devolucion) 
                  VALUES ($id_compra, $id_producto, $cantidad, $precio_compra, 0)");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Éxito - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .success-box { background: white; padding: 35px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align: center; max-width: 450px; border-top: 4px solid #28a745; }
        h2 { color: #28a745; margin-top: 0; }
        p { color: #555; line-height: 1.6; }
        .btn-container { margin-top: 25px; display: flex; justify-content: center; gap: 15px; }
        .btn { padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 14px; }
        .btn-menu { background-color: #007bff; color: white; }
        .btn-menu:hover { background-color: #0056b3; }
        .btn-again { background-color: #6c757d; color: white; }
        .btn-again:hover { background-color: #5a6268; }
    </style>
</head>
<body>

<div class="success-box">
    <h2>¡Compra Registrada con Éxito!</h2>
    <p>La mercadería ha sido ingresada al inventario correctamente y el stock fue actualizado.</p>
    <p>Producto: <strong><?php echo htmlspecialchars($nombre_producto); ?></strong><br>
       Cantidad ingresada: <strong><?php echo $cantidad; ?> unidades</strong><br>
       Total de la Operación: <strong>Q<?php echo number_format($total_factura, 2); ?></strong></p>
    
    <div class="btn-container">
        <a href="menu.php" class="btn btn-menu">🏠 Menú Principal</a>
        <a href="compras.php" class="btn btn-again">📦 Otra Compra</a>
    </div>
</div>

</body>
</html>