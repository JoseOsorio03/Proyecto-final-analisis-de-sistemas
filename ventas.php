<?php
include("conexion.php");
$clientes = $conexion->query("SELECT * FROM clientes ORDER BY id_cliente ASC");
$productos = $conexion->query("SELECT * FROM productos WHERE stock_actual > 0");

// Guardamos los datos de los productos en un arreglo para usarlos con JavaScript
$lista_productos_js = [];
while($p = $productos->fetch_assoc()) {
    $lista_productos_js[] = $p;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta Múltiple - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 750px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { color: #007bff; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-add { background-color: #28a745; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; width: auto; }
        .btn-submit { width: 100%; padding: 12px; background-color: #007bff; border: none; color: white; font-size: 16px; border-radius: 4px; cursor: pointer; margin-top: 15px; font-weight: bold; }
        .btn-submit:hover { background-color: #0056b3; }
        .nuevo-cliente-box { background-color: #e9ecef; padding: 15px; border-radius: 6px; border-left: 4px solid #007bff; margin-top: 10px; display: none; }
        
        /* Tabla del carrito */
        .tabla-carrito { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .tabla-carrito th, .tabla-carrito td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .tabla-carrito th { background-color: #343a40; color: white; }
        .total-box { text-align: right; font-size: 18px; font-weight: bold; margin-top: 15px; color: #333; }
        
        .nav-links { text-align: center; margin-top: 20px; }
        .nav-links a { color: #007bff; text-decoration: none; margin: 0 10px; }
    </style>
    <script>
        // Traemos los productos desde PHP a JavaScript
        var productosDisponibles = <?php echo json_encode($lista_productos_js); ?>;
        var carrito = [];

        function verificarCliente(select) {
            var box = document.getElementById("box_nuevo_cliente");
            if (select.value === "nuevo") {
                box.style.display = "block";
                document.getElementById("nombre_nuevo").required = true;
                document.getElementById("nombre_nuevo").focus();
            } else {
                box.style.display = "none";
                document.getElementById("nombre_nuevo").required = false;
            }
        }

        // Función para agregar un producto a la lista temporal (Carrito)
        function agregarAlCarrito() {
            var selectProd = document.getElementById("select_producto");
            var idProd = selectProd.value;
            var cantidad = parseInt(document.getElementById("cantidad_vender").value);

            if (!idProd || idProd === "" || isNaN(cantidad) || cantidad <= 0) {
                alert("Por favor seleccione un producto y coloque una cantidad válida.");
                return;
            }

            // Buscamos los detalles del producto en nuestra lista
            var productoInfo = productosDisponibles.find(p => p.id_producto == idProd);

            if (cantidad > parseInt(productoInfo.stock_actual)) {
                alert("No puedes vender más de las unidades disponibles en stock (" + productoInfo.stock_actual + ").");
                return;
            }

            // Revisamos si el producto ya estaba en el carrito para solo sumar la cantidad
            var existe = carrito.find(item => item.id_producto == idProd);
            if (existe) {
                if ((existe.cantidad + cantidad) > parseInt(productoInfo.stock_actual)) {
                    alert("La suma de las cantidades supera el stock actual disponible.");
                    return;
                }
                existe.cantidad += cantidad;
                existe.subtotal = existe.cantidad * parseFloat(productoInfo.precio_venta);
            } else {
                // Lo metemos como nuevo ítem al carrito
                var subtotal = cantidad * parseFloat(productoInfo.precio_venta);
                carrito.push({
                    id_producto: productoInfo.id_producto,
                    nombre: productoInfo.nombre,
                    precio: parseFloat(productoInfo.precio_venta),
                    cantidad: cantidad,
                    subtotal: subtotal
                });
            }

            // Limpiamos la casilla de cantidad
            document.getElementById("cantidad_vender").value = "";
            actualizarTablaHTML();
        }

        // Dibuja la tabla del carrito en la pantalla y prepara los datos para mandarlos a PHP
        function actualizarTablaHTML() {
            var cuerpo = document.getElementById("cuerpo_carrito");
            cuerpo.innerHTML = "";
            var granTotal = 0;

            carrito.forEach(function(item, index) {
                granTotal += item.subtotal;
                var fila = "<tr>" +
                           "<td>" + item.nombre + "</td>" +
                           "<td>Q" + item.precio.toFixed(2) + "</td>" +
                           "<td>" + item.cantidad + " uds</td>" +
                           "<td>Q" + item.subtotal.toFixed(2) + "</td>" +
                           "<td><button type='button' onclick='eliminarItem(" + index + ")' style='background:#d9534f; color:white; border:none; padding:4px 8px; border-radius:4px; cursor:pointer;'>❌</button></td>" +
                           "</tr>";
                cuerpo.innerHTML += fila;
            });

            document.getElementById("texto_total").innerText = "Q" + granTotal.toFixed(2);
            
            // Convertimos el carrito en texto JSON y lo metemos en el input oculto para que PHP lo reciba
            document.getElementById("input_carrito_json").value = JSON.stringify(carrito);
        }

        function eliminarItem(index) {
            carrito.splice(index, 1);
            actualizarTablaHTML();
        }

        function validarEnvio(e) {
            if (carrito.length === 0) {
                alert("Debes agregar por lo menos un producto a la lista antes de procesar la venta.");
                e.preventDefault();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Registrar Nueva Venta (Múltiples Productos)</h2>
    
    <form action="procesar_venta.php" method="POST" onsubmit="return validarEnvio(event)">
        <input type="hidden" name="tipo_pago" value="Contado">
        
        <input type="hidden" name="carrito_json" id="input_carrito_json">

        <div class="form-group">
            <label>Seleccionar Cliente:</label>
            <select name="id_cliente" id="id_cliente" onchange="verificarCliente(this)" required>
                <option value="">-- Elija un Cliente --</option>
                <option value="nuevo">➕ Crear Nuevo Cliente --</option>
                <?php foreach($lista_productos_js as $prod_test): /* Esto es solo para reiniciar el puntero si fuera necesario, pero usamos la variable cargada arriba */ endforeach; ?>
                <?php 
                // Volvemos a jalar los clientes de forma limpia
                $clientes = $conexion->query("SELECT * FROM clientes ORDER BY id_cliente ASC");
                while($c = $clientes->fetch_assoc()): 
                    $nit_cliente = isset($c['nit']) ? $c['nit'] : 'C/F';
                ?>
                    <option value="<?php echo $c['id_cliente']; ?>">
                        <?php echo htmlspecialchars($c['nombre_cliente']) . " (NIT: " . htmlspecialchars($nit_cliente) . ")"; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div id="box_nuevo_cliente" class="nuevo-cliente-box">
            <h4>Datos del Nuevo Cliente</h4>
            <div class="form-group">
                <label>Nombre Completo:</label>
                <input type="text" id="nombre_nuevo" name="nombre_nuevo" placeholder="Ej: Juan Pérez">
            </div>
            <div class="form-group">
                <label>NIT:</label>
                <input type="text" id="nit_nuevo" name="nit_nuevo" placeholder="Ej: 1234567-8" value="C/F">
            </div>
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <h3>Añadir Productos a la Lista</h3>
        <div style="background: #eef2f7; padding: 15px; border-radius: 6px; display: flex; gap: 10px; align-items: flex-end;">
            <div style="flex: 2;">
                <label>Seleccionar Producto:</label>
                <select id="select_producto">
                    <option value="">-- Seleccione un artículo --</option>
                    <?php foreach($lista_productos_js as $p): ?>
                        <option value="<?php echo $p['id_producto']; ?>">
                            <?php echo htmlspecialchars($p['nombre']); ?> (Precio: Q<?php echo $p['precio_venta']; ?> | Stock: <?php echo $p['stock_actual']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="flex: 1;">
                <label>Cantidad:</label>
                <input type="number" id="cantidad_vender" min="1" placeholder="¿Cuántos?">
            </div>
            <div>
                <button type="button" onclick="agregarAlCarrito()" class="btn-add">➕ Agregar</button>
            </div>
        </div>

        <table class="tabla-carrito">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio Unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Quitar</th>
                </tr>
            </thead>
            <tbody id="cuerpo_carrito">
                <tr>
                    <td colspan="5" style="text-align: center; color: #999;">Ningún producto agregado todavía a la lista.</td>
                </tr>
            </tbody>
        </table>

        <div class="total-box">
            TOTAL DE LA VENTA: <span id="texto_total">Q0.00</span>
        </div>

        <button type="submit" class="btn-submit">🔒 Finalizar Venta y Generar Ticket</button>
    </form>

    <div class="nav-links">
        <a href="menu.php" style="background-color: #6c757d; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; font-weight: bold; margin-right: 10px;">🏠 Menú Principal</a>
    </div>
</div>

</body>
</html>