<?php
include("conexion.php");

// Consulta avanzada: Une las compras con los proveedores y el detalle de lo adquirido
$query = "SELECT c.id_compra, c.fecha, c.tipo_pago, c.total,
          prov.nombre_proveedor, IFNULL(prov.telefono, 'S/T') as telefono_prov,
          GROUP_CONCAT(CONCAT(dc.cantidad, 'x ', p.nombre) SEPARATOR ', ') as articulos_comprados
          FROM compras c
          INNER JOIN proveedores prov ON c.id_proveedor = prov.id_proveedor
          INNER JOIN detalle_compras dc ON c.id_compra = dc.id_compra
          INNER JOIN productos p ON dc.id_producto = p.id_producto
          GROUP BY c.id_compra
          ORDER BY c.id_compra DESC";

$resultado = $conexion->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Compras Detallado - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 1000px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { color: #28a745; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #28a745; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .text-right { text-align: right; font-weight: bold; }
        .badge-proveedor { color: #333; font-weight: bold; }
        .tel-text { color: #666; font-size: 12px; display: block; }
        .items-text { color: #555; font-style: italic; font-size: 13px; }
        .nav-links { text-align: center; margin-top: 25px; }
        .nav-links a { color: #007bff; text-decoration: none; margin: 0 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Historial General de Compras Detallado</h2>
    <p style="text-align: center; color: #666;">Listado oficial de egresos, abastecimiento con proveedores y desglose de mercadería recibida.</p>

    <table>
        <thead>
            <tr>
                <th>No. Compra</th>
                <th>Fecha y Hora</th>
                <th>Proveedor / Empresa</th>
                <th>Artículos Adquiridos (Cantidad x Producto)</th>
                <th>Condición</th>
                <th>Total Invertido</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $gran_total_compras = 0;
            if($resultado && $resultado->num_rows > 0): 
            ?>
                <?php while($c = $resultado->fetch_assoc()): 
                    $gran_total_compras += $c['total'];
                ?>
                    <tr>
                        <td><strong>#<?php echo $c['id_compra']; ?></strong></td>
                        <td><?php echo $c['fecha']; ?></td>
                        <td>
                            <span class="badge-proveedor"><?php echo htmlspecialchars($c['nombre_proveedor']); ?></span>
                            <span class="tel-text">Tel: <?php echo htmlspecialchars($c['telefono_prov']); ?></span>
                        </td>
                        <td>
                            <span class="items-text"><?php echo htmlspecialchars($c['articulos_comprados']); ?></span>
                        </td>
                        <td><span style="background: #e8f5e9; color: #2e7d32; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;"><?php echo $c['tipo_pago']; ?></span></td>
                        <td style="font-weight: bold; color: #2c3e50;">Q<?php echo number_format($c['total'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
                
                <tr style="background-color: #e9ecef;">
                    <td colspan="5" class="text-right">TOTAL INVERTIDO EN MERCADERÍA:</td>
                    <td style="font-size: 16px; color: #c0392b; font-weight: bold;">Q<?php echo number_format($gran_total_compras, 2); ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999; padding: 20px;">Aún no se han registrado compras a proveedores.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="menu.php" style="background-color: #6c757d; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none;">🏠 Menú Principal</a>
        <a href="compras.php" style="background-color: #28a745; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none;">📦 Nueva Compra</a>
    </div>
</div>

</body>
</html>