<?php
// Iniciamos sesión para verificar que el usuario realmente se logueó
session_start();
if (!isset($_SESSION['usuario'])) {
    // Si alguien intenta entrar escribiendo la URL sin loguearse, lo mandamos al login
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Principal - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #343a40; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { margin: 0; font-size: 20px; }
        .navbar a { color: #dc3545; text-decoration: none; font-weight: bold; }
        .container { max-width: 900px; margin: 40px auto; padding: 20px; text-align: center; }
        .welcome-msg { color: #333; margin-bottom: 30px; }
        .menu-grid { display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin-top: 20px; }
        .menu-card { background: white; padding: 30px; width: 200px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); text-decoration: none; color: #333; transition: transform 0.2s, box-shadow 0.2s; border-top: 4px solid #007bff; box-sizing: border-box; }
        .menu-card:hover { transform: translateY(-5px); box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        .menu-card.compras { border-top-color: #28a745; }
        .menu-card.devoluciones { border-top-color: #d9534f; }
        .menu-card.reportes { border-top-color: #17a2b8; }
        .menu-card.usuarios { border-top-color: #6f42c1; } /* Color morado para el módulo de usuarios */
        .menu-card h3 { margin: 10px 0 0 0; font-size: 18px; }
        .menu-card p { font-size: 13px; color: #777; margin: 8px 0 0 0; }
    </style>
</head>
<body>

<div class="navbar">
    <h1>POS Retail - Sistema de Control</h1>
    <div>
        <span style="margin-right: 15px;">Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></span>
        <a href="logout.php">Cerrar Sesión</a>
    </div>
</div>

<div class="container">
    <div class="welcome-msg">
        <h2>¿Qué deseas hacer hoy?</h2>
        <p>Selecciona uno de los módulos operativos del sistema para comenzar.</p>
    </div>

    <div class="menu-grid">
        <a href="ventas.php" class="menu-card">
            <h3>🛒 Módulo Ventas</h3>
            <p>Registrar salidas y generar comprobantes.</p>
        </a>

        <a href="compras.php" class="menu-card compras">
            <h3>📦 Módulo Compras</h3>
            <p>Ingresar mercadería e incrementar stock.</p>
        </a>

        <a href="devoluciones.php" class="menu-card devoluciones">
            <h3>⚠️ Devoluciones</h3>
            <p>Regresar productos dañados a proveedores.</p>
        </a>

        <a href="inventario.php" class="menu-card" style="border-top-color: #17a2b8;">
            <h3>📋 Ver Inventario</h3>
            <p>Buscar productos y revisar stock total.</p>
        </a>

        <a href="reporte_ventas.php" class="menu-card reportes">
            <h3>📊 Reporte Ventas</h3>
            <p>Ver historial y totales de lo vendido.</p>
        </a>

        <a href="reporte_compras.php" class="menu-card compras">
            <h3>📈 Reporte Compras</h3>
            <p>Ver historial de facturas de proveedores.</p>
        </a>

        <a href="reporte_devoluciones.php" class="menu-card devoluciones">
            <h3>📉 Rep. Devoluciones</h3>
            <p>Ver el registro de productos devueltos.</p>
        </a>

        <a href="cambiar_password.php" class="menu-card" style="border-top-color: #ffc107;">
            <h3>🔑 Cambiar Clave</h3>
            <p>Actualizar tu contraseña de acceso al sistema.</p>
        </a>
        
        <?php if (isset($_SESSION['rol']) && strtolower($_SESSION['rol']) === 'administrador'): ?>
            <a href="crear_usuario.php" class="menu-card usuarios">
                <span style="font-size: 24px;">👥</span>
                <h3>Administrar Usuarios</h3>
                <p>Controlar accesos, bloqueos y cuentas.</p>
            </a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>