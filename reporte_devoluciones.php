<?php
include("conexion.php");

// Consulta avanzada: Filtra solo los detalles que tienen marcado 'es_devolucion = 1'
$query = "SELECT c.id_compra, c.fecha,
          prov.nombre_proveedor, IFNULL(prov.telefono, 'S/T') as telefono_prov,
          GROUP_CONCAT(CONCAT(dc.cantidad, 'x ', p.nombre) SEPARATOR ', ') as articulos_devueltos,
          SUM(dc.cantidad * dc.precio_compra) as total_devolucion
          FROM compras c
          INNER JOIN proveedores prov ON c.id_proveedor = prov.id_proveedor
          INNER JOIN detalle_compras dc ON c.id_compra = dc.id_compra
          INNER JOIN productos p ON dc.id_producto = p.id_producto
          WHERE dc.es_devolucion = 1
          GROUP BY c.id_compra
          ORDER BY c.id_compra DESC";

$resultado = $conexion->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Devoluciones - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 1000px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { color: #d9534f; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #d9534f; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .text-right { text-align: right; font-weight: bold; }
        .badge-proveedor { color: #333; font-weight: bold; }
        .tel-text { color: #666; font-size: 12px; display: block; }
        .items-text { color: #c0392b; font-style: italic; font-size: 13px; font-weight: bold; }
        .nav-links { text-align: center; margin-top: 25px; }
        .nav-links a { color: #007bff; text-decoration: none; margin: 0 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Historial de Devoluciones a Proveedores</h2>
    <p style="text-align: center; color: #666;">Registro oficial de productos defectuosos o dañados que salieron del inventario hacia los proveedores.</p>

    <table>
        <thead>
            <tr>
                <th>No. Operación</th>
                <th>Fecha y Hora</th>
                <th>Proveedor / Empresa</th>
                <th>Artículos Devueltos (Cantidad x Producto)</th>
                <th>Estado</th>
                <th>Valor Recuperado/Ajustado</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $gran_total_devoluciones = 0;
            if($resultado && $resultado->num_rows > 0): 
            ?>
                <?php while($d = $resultado->fetch_assoc()): 
                    $gran_total_devoluciones += $d['total_devolucion'];
                ?>
                    <tr>
                        <td><strong>#<?php echo $d['id_compra']; ?></strong></td>
                        <td><?php echo $d['fecha']; ?></td>
                        <td>
                            <span class="badge-proveedor"><?php echo htmlspecialchars($d['nombre_proveedor']); ?></span>
                            <span class="tel-text">Tel: <?php echo htmlspecialchars($d['telefono_prov']); ?></span>
                        </td>
                        <td>
                            <span class="items-text">⚠️ <?php echo htmlspecialchars($d['articulos_devueltos']); ?></span>
                        </td>
                        <td><span style="background: #ffebee; color: #c62828; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">Devuelto</span></td>
                        <td style="font-weight: bold; color: #2c3e50;">Q<?php echo number_format($d['total_devolucion'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
                
                <tr style="background-color: #e9ecef;">
                    <td colspan="5" class="text-right">TOTAL COMPENSADO POR DEVOLUCIONES:</td>
                    <td style="font-size: 16px; color: #d9534f; font-weight: bold;">Q<?php echo number_format($gran_total_devoluciones, 2); ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999; padding: 20px;">No se registran devoluciones de mercadería hasta el momento.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="menu.php" style="background-color: #6c757d; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none;">🏠 Menú Principal</a>
    </div>
</div>

</body>
</html>