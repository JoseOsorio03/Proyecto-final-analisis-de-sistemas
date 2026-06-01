<?php
include("conexion.php");
// Jalamos los productos para saber a cuál le vamos a quitar stock
$productos = $conexion->query("SELECT * FROM productos WHERE stock_actual > 0");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Devolución a Proveedor - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 500px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { color: #d9534f; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #d9534f; border: none; color: white; font-size: 16px; border-radius: 4px; cursor: pointer; margin-top: 15px; }
        button:hover { background-color: #c9302c; }
        .nav-links { text-align: center; margin-top: 20px; }
        .nav-links a { color: #007bff; text-decoration: none; margin: 0 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Devolución de Producto a Proveedor</h2>
    <p style="font-size: 14px; color: #666; text-align: center;">Resta unidades del inventario por desperfectos o cambios.</p>
    
    <form action="procesar_devolucion.php" method="POST">
        <div class="form-group">
            <label>Seleccionar Producto:</label>
            <select name="id_producto" required>
                <option value="">-- Seleccione el producto --</option>
                <?php while($p = $productos->fetch_assoc()): ?>
                    <option value="<?php echo $p['id_producto']; ?>">
                        <?php echo $p['nombre']; ?> (Stock actual: <?php echo $p['stock_actual']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Cantidad a Devolver:</label>
            <input type="number" name="cantidad" min="1" placeholder="¿Cuántas unidades regresará?" required>
        </div>

        <button type="submit">Aplicar Devolución (Restar Stock)</button>
    </form>

    <div class="nav-links">
        <a href="menu.php" style="background-color: #6c757d; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; font-weight: bold; margin-right: 10px;">🏠 Menú Principal</a>
        <a href="compras.php">Ir a Compras</a> | 
        <a href="index.php">Salir</a>
    </div>
</div>

</body>
</html>