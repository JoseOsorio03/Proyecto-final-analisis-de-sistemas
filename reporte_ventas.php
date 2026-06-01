<?php
include("conexion.php");

// Consulta avanzada: Une las ventas con clientes y los detalles de productos
$query = "SELECT v.id_venta, v.fecha, v.tipo_pago, v.total,
          c.nombre_cliente, IFNULL(c.nit, 'C/F') as nit_cliente,
          GROUP_CONCAT(CONCAT(dv.cantidad, 'x ', p.nombre) SEPARATOR ', ') as articulos_vendidos
          FROM ventas v
          INNER JOIN clientes c ON v.id_cliente = c.id_cliente
          INNER JOIN detalle_ventas dv ON v.id_venta = dv.id_venta
          INNER JOIN productos p ON dv.id_producto = p.id_producto
          GROUP BY v.id_venta
          ORDER BY v.id_venta DESC";

$resultado = $conexion->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas Detallado - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 1000px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { color: #007bff; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .text-right { text-align: right; font-weight: bold; }
        .badge-cliente { color: #333; font-weight: bold; }
        .nit-text { color: #666; font-size: 12px; display: block; }
        .items-text { color: #555; font-style: italic; font-size: 13px; }
        .nav-links { text-align: center; margin-top: 25px; }
        .nav-links a { color: #007bff; text-decoration: none; margin: 0 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Historial General de Ventas Detallado</h2>
    <p style="text-align: center; color: #666;">Listado oficial de ingresos, clientes y desglose de artículos facturados.</p>

    <table>
        <thead>
            <tr>
                <th>No. Factura</th>
                <th>Fecha y Hora</th>
                <th>Cliente / Comprador</th>
                <th>Artículos Vendidos (Cantidad x Producto)</th>
                <th>Condición</th>
                <th>Total Generado</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $gran_total_reporte = 0;
            if($resultado && $resultado->num_rows > 0): 
            ?>
                <?php while($v = $resultado->fetch_assoc()): 
                    $gran_total_reporte += $v['total'];
                ?>
                    <tr>
                        <td><strong>#<?php echo $v['id_venta']; ?></strong></td>
                        <td><?php echo $v['fecha']; ?></td>
                        <td>
                            <span class="badge-cliente"><?php echo htmlspecialchars($v['nombre_cliente']); ?></span>
                            <span class="nit-text">NIT: <?php echo htmlspecialchars($v['nit_cliente']); ?></span>
                        </td>
                        <td>
                            <span class="items-text"><?php echo htmlspecialchars($v['articulos_vendidos']); ?></span>
                        </td>
                        <td><span style="background: #e1f5fe; color: #0288d1; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;"><?php echo $v['tipo_pago']; ?></span></td>
                        <td style="font-weight: bold; color: #2c3e50;">Q<?php echo number_format($v['total'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
                
                <tr style="background-color: #e9ecef;">
                    <td colspan="5" class="text-right">SUMA TOTAL DE INGRESOS EN CAJA:</td>
                    <td style="font-size: 16px; color: #28a745; font-weight: bold;">Q<?php echo number_format($gran_total_reporte, 2); ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999; padding: 20px;">Aún no se han procesado ventas en el sistema.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="menu.php" style="background-color: #6c757d; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none;">🏠 Menú Principal</a>
        <a href="ventas.php" style="background-color: #007bff; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none;">🛒 Nueva Venta</a>
    </div>
</div>

</body>
</html>