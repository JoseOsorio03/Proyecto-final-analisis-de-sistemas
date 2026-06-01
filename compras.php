<?php
include("conexion.php");

// 1. Jalamos todos los proveedores existentes
$proveedores = $conexion->query("SELECT * FROM proveedores ORDER BY id_proveedor ASC");

// 2. Mapeamos qué productos le pertenecen a cada proveedor junto con su ÚLTIMO PRECIO DE COMPRA
$productos_por_proveedor = [];
$query_prod = "SELECT c.id_provider, p.nombre, p.stock_actual, p.precio_venta, dc.precio_compra
               FROM productos p
               INNER JOIN detalle_compras dc ON p.id_producto = dc.id_producto
               INNER JOIN compras c ON dc.id_compra = c.id_compra
               WHERE dc.id_detalle_compra = (
                   SELECT MAX(dc2.id_detalle_compra) 
                   FROM detalle_compras dc2 
                   WHERE dc2.id_producto = p.id_producto
               )
               GROUP BY c.id_provider, p.id_producto";

// Validamos el nombre de la columna por si usas id_proveedor
$test_col = $conexion->query("SHOW COLUMNS FROM compras LIKE 'id_proveedor'");
if ($test_col->num_rows > 0) {
    $query_prod = str_replace('id_provider', 'id_proveedor', $query_prod);
}

$res_prod = $conexion->query($query_prod);
if ($res_prod) {
    while ($row = $res_prod->fetch_assoc()) {
        $id_prov = isset($row['id_provider']) ? $row['id_provider'] : $row['id_proveedor'];
        $productos_por_proveedor[$id_prov][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Compra - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 700px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { color: #28a745; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #28a745; border: none; color: white; font-size: 16px; border-radius: 4px; cursor: pointer; margin-top: 15px; }
        button:hover { background-color: #218838; }
        .nuevo-proveedor-box { background-color: #e9ecef; padding: 15px; border-radius: 6px; border-left: 4px solid #28a745; margin-top: 10px; display: none; }
        .historial-box { background-color: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #17a2b8; margin: 15px 0; display: none; }
        .historial-box table { width: 100%; border-collapse: collapse; font-size: 13px; margin-top: 5px; }
        .historial-box th, .historial-box td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .historial-box th { background-color: #17a2b8; color: white; }
        .nav-links { text-align: center; margin-top: 20px; }
        .nav-links a { color: #007bff; text-decoration: none; margin: 0 10px; }
    </style>
    <script>
        // Objeto JSON con los datos cargados desde PHP
        var mapaProductos = <?php echo json_encode($productos_por_proveedor); ?>;

        function actualizarInterfaz(select) {
            var boxProveedor = document.getElementById("box_nuevo_proveedor");
            var boxHistorial = document.getElementById("box_historial");
            var tablaCuerpo = document.getElementById("tabla_productos_cuerpo");
            
            boxProveedor.style.display = "none";
            boxHistorial.style.display = "none";
            document.getElementById("nombre_prov_nuevo").required = false;
            document.getElementById("telefono_prov_nuevo").required = false;

            if (select.value === "nuevo") {
                boxProveedor.style.display = "block";
                document.getElementById("nombre_prov_nuevo").required = true;
                document.getElementById("telefono_prov_nuevo").required = true;
            } else if (select.value !== "") {
                var idProv = select.value;
                tablaCuerpo.innerHTML = ""; 
                
                if (mapaProductos[idProv] && mapaProductos[idProv].length > 0) {
                    boxHistorial.style.display = "block";
                    mapaProductos[idProv].forEach(function(prod) {
                        // Agregamos la columna con el precio de compra histórico
                        var fila = "<tr>" +
                                   "<td>" + prod.nombre + "</td>" +
                                   "<td>" + prod.stock_actual + " uds</td>" +
                                   "<td style='color: #d9534f; font-weight: bold;'>Q" + parseFloat(prod.precio_compra).toFixed(2) + "</td>" +
                                   "<td style='color: #28a745; font-weight: bold;'>Q" + parseFloat(prod.precio_venta).toFixed(2) + "</td>" +
                                   "</tr>";
                        tablaCuerpo.innerHTML += fila;
                    });
                }
            }
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Registrar Compra a Proveedor</h2>
    
    <form action="procesar_compra.php" method="POST">
        <input type="hidden" name="tipo_pago" value="Contado">

        <div class="form-group">
            <label>Seleccionar Proveedor:</label>
            <select name="id_proveedor" id="id_proveedor" onchange="actualizarInterfaz(this)" required>
                <option value="">-- Elija un Proveedor --</option>
                <option value="nuevo">➕ Crear Nuevo Proveedor --</option>
                <?php while($p = $proveedores->fetch_assoc()): ?>
                    <option value="<?php echo $p['id_proveedor']; ?>">
                        <?php echo htmlspecialchars($p['nombre_proveedor']) . " (Tel: " . htmlspecialchars($p['telefono']) . ")"; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div id="box_historial" class="historial-box">
            <strong>📋 Historial de Productos de este Proveedor:</strong>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Stock Actual</th>
                        <th>Último Costo (Compra)</th>
                        <th>Precio Venta Público</th>
                    </tr>
                </thead>
                <tbody id="tabla_productos_cuerpo">
                    </tbody>
            </table>
        </div>

        <div id="box_nuevo_proveedor" class="nuevo-proveedor-box">
            <h4>Datos del Nuevo Proveedor</h4>
            <div class="form-group">
                <label>Nombre del Proveedor / Empresa:</label>
                <input type="text" id="nombre_prov_nuevo" name="nombre_prov_nuevo" placeholder="Ej: Distribuidora del Norte">
            </div>
            <div class="form-group">
                <label>Teléfono:</label>
                <input type="text" id="telefono_prov_nuevo" name="telefono_prov_nuevo" placeholder="Ej: 7766-5544">
            </div>
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <h3>Agregar Producto a la Compra</h3>
        <p style="font-size: 12px; color: #666; margin-top: -10px; margin-bottom: 15px;">Ingresa la mercadería recibida. Si el nombre ya existe, el sistema sumará el stock de inmediato.</p>

        <div class="form-group">
            <label>Nombre del Producto:</label>
            <input type="text" name="nombre_producto" placeholder="Ej: Cuaderno de espiral" required>
        </div>

        <div class="form-group">
            <label>Precio de Compra (Costo):</label>
            <input type="number" step="0.01" name="precio_compra" placeholder="0.00" required>
        </div>

        <div class="form-group">
            <label>Precio de Venta al Público:</label>
            <input type="number" step="0.01" name="precio_venta" placeholder="0.00" required>
        </div>

        <div class="form-group">
            <label>Cantidad de Unidades:</label>
            <input type="number" name="cantidad" placeholder="Cantidad que está ingresando" required>
        </div>

        <button type="submit">Guardar Compra e Incrementar Stock</button>
    </form>

    <div class="nav-links">
        <a href="menu.php" style="background-color: #6c757d; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; font-weight: bold; margin-right: 10px;">🏠 Menú Principal</a>
    </div>
</div>

</body>
</html>