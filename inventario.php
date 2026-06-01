<?php
include("conexion.php");

// Inicializamos la variable de búsqueda
$buscar = "";
$where = "";

// Si el usuario escribió algo en el buscador, armamos el filtro
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $buscar = $_GET['buscar'];
    // Filtra por ID de producto o por el nombre del producto
    $where = " WHERE p.id_producto = '$buscar' OR p.nombre LIKE '%$buscar%' ";
}

// Consulta avanzada: Une productos con compras y proveedores para saber quién lo vendió
$query = "SELECT p.id_producto, p.nombre, p.precio_venta, p.stock_actual,
          IFNULL(prov.nombre_proveedor, 'Sin Proveedor Asignado') as proveedor
          FROM productos p
          LEFT JOIN detalle_compras dc ON p.id_producto = dc.id_producto
          LEFT JOIN compras c ON dc.id_compra = c.id_compra
          LEFT JOIN proveedores prov ON c.id_proveedor = prov.id_proveedor
          $where
          GROUP BY p.id_producto
          ORDER BY p.id_producto ASC";

$resultado = $conexion->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Stock - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 900px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { color: #17a2b8; text-align: center; }
        .search-box { display: flex; gap: 10px; margin-bottom: 20px; justify-content: center; }
        .search-box input { width: 60%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .search-box button, .search-box a { padding: 10px 20px; border: none; border-radius: 4px; text-decoration: none; font-weight: bold; cursor: pointer; text-align: center; }
        .btn-search { background-color: #17a2b8; color: white; }
        .btn-clear { background-color: #6c757d; color: white; line-height: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #17a2b8; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; color: white; }
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #d9534f; }
        .nav-links { text-align: center; margin-top: 20px; }
        .nav-links a { color: #007bff; text-decoration: none; margin: 0 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Control de Inventario y Stock</h2>
    <p style="text-align: center; color: #666;">Consulta el total de existencias disponibles y sus respectivos proveedores.</p>

    <form action="inventario.php" method="GET" class="search-box">
        <input type="text" name="buscar" placeholder="Buscar por ID o Nombre del producto..." value="<?php echo htmlspecialchars($buscar); ?>">
        <button type="submit" class="btn-search">🔍 Buscar</button>
        <?php if (!empty($buscar)): ?>
            <a href="inventario.php" class="btn-clear">Mostrar Todo</a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>Código (ID)</th>
                <th>Nombre del Producto</th>
                <th>Proveedor Asociado</th>
                <th>Precio de Venta</th>
                <th>Stock Disponible</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if($resultado && $resultado->num_rows > 0): ?>
                <?php while($p = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $p['id_producto']; ?></td>
                        <td><strong><?php echo $p['nombre']; ?></strong></td>
                        <td style="color: #555; font-style: italic;"><?php echo $p['proveedor']; ?></td>
                        <td>Q<?php echo number_format($p['precio_venta'], 2); ?></td>
                        <td><?php echo $p['stock_actual']; ?> unidades</td>
                        <td>
                            <?php if($p['stock_actual'] > 0): ?>
                                <span class="badge badge-success">Disponible</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Agotado</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">No se encontraron productos con los criterios ingresados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="menu.php" style="background-color: #6c757d; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; font-weight: bold; margin-right: 10px;">🏠 Menú Principal</a>
        <a href="ventas.php">Ir a Ventas</a> | 
        <a href="compras.php">Ir a Compras</a>
    </div>
</div>

</body>
</html>