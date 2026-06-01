<?php
include("conexion.php");

$id_producto = $_POST['id_producto'];
$cantidad_devolver = $_POST['cantidad'];

// 1. PASO: Consultar el stock actual del producto
$consulta = $conexion->query("SELECT * FROM productos WHERE id_producto = $id_producto");
$prod = $consulta->fetch_assoc();

if ($cantidad_devolver > $prod['stock_actual']) {
    die("
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Error - POS Retail</title>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .error-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align: center; max-width: 400px; border-top: 4px solid #d9534f; }
            h3 { color: #d9534f; margin-top: 0; }
            .btn { display: inline-block; background-color: #6c757d; color: white; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold; margin-top: 15px; }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h3>¡Operación Inválida!</h3>
            <p>No puedes devolver más unidades de las que tienes en existencia actualmente. Stock disponible: <strong>{$prod['stock_actual']}</strong></p>
            <a href='devoluciones.php' class='btn'>Regresar a Intentar</a>
        </div>
    </body>
    </html>
    ");
}

// 2. PASO: Buscar la última compra real de ese producto para clonar el proveedor y el precio
// Usamos los mismos nombres de tablas y columnas que pusiste en tu reporte
$buscar_origen = $conexion->query("
    SELECT c.id_proveedor, dc.precio_compra 
    FROM detalle_compras dc
    INNER JOIN compras c ON dc.id_compra = c.id_compra
    WHERE dc.id_producto = $id_producto
    ORDER BY c.id_compra DESC 
    LIMIT 1
");

if ($buscar_origen && $buscar_origen->num_rows > 0) {
    $origen = $buscar_origen->fetch_assoc();
    $id_proveedor = $origen['id_proveedor'];
    $precio_compra = $origen['precio_compra'];
} else {
    // Por si acaso el producto se metió manualmente y nunca se ha comprado en el sistema
    $id_proveedor = 1; // ID de un proveedor por defecto
    $precio_compra = 0.00;
}

// 3. PASO: Restar la cantidad del stock actual
$nuevo_stock = $prod['stock_actual'] - $cantidad_devolver;
$conexion->query("UPDATE productos SET stock_actual = $nuevo_stock WHERE id_producto = $id_producto");

// 4. PASO: Crear el registro maestro en la tabla 'compras' con su proveedor correcto
$conexion->query("INSERT INTO compras (id_proveedor, fecha) VALUES ($id_proveedor, NOW())");
$id_nueva_compra = $conexion->insert_id; 

// 5. PASO: Insertar en 'detalle_compras' amarrado al ID generado y con la marca 'es_devolucion = 1'
$conexion->query("INSERT INTO detalle_compras (id_compra, id_producto, cantidad, precio_compra, es_devolucion) 
                  VALUES ($id_nueva_compra, $id_producto, $cantidad_devolver, $precio_compra, 1)");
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
    <h2>¡Devolución Realizada con Éxito!</h2>
    <p>Se han retirado exitosamente las unidades del inventario por concepto de devolución al proveedor.</p>
    <p>Producto: <strong><?php echo $prod['nombre']; ?></strong><br>
       Cantidad devuelta: <strong><?php echo $cantidad_devolver; ?> unidades</strong><br>
       Nuevo stock en bodega: <strong><?php echo $nuevo_stock; ?> unidades</strong></p>
    
    <div class="btn-container">
        <a href="menu.php" class="btn btn-menu">🏠 Menú Principal</a>
        <a href="devoluciones.php" class="btn btn-again">⬅️ Otra Devolución</a>
    </div>
</div>

</body>
</html>