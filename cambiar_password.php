<?php
session_start();
// Si no hay sesión activa, rebota al login principal
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-top: 4px solid #ffc107; }
        h2 { color: #333; margin-top: 0; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 14px; }
        .btn-guardar { background-color: #28a745; color: white; padding: 12px 20px; border: none; cursor: pointer; font-weight: bold; border-radius: 4px; width: 100%; font-size: 15px; }
        .btn-guardar:hover { background-color: #218838; }
        .nav-link { display: inline-block; margin-bottom: 20px; color: white; background-color: #6c757d; padding: 8px 15px; text-decoration: none; font-weight: bold; border-radius: 4px; }
        .alert { padding: 12px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; font-size: 14px; text-align: center; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>

<div class="container">
    <a href="menu.php" class="nav-link">🏠 Volver al Menú</a>
    
    <h2>🔑 Cambiar Contraseña</h2>
    <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Gestiona la seguridad de tu cuenta. Al actualizarla, se aplicará el cifrado hash de inmediato.</p>

    <?php if (isset($_GET['error'])): ?>
        <?php if ($_GET['error'] == 'clave_incorrecta'): ?>
            <div class="alert alert-error">❌ La contraseña actual es incorrecta.</div>
        <?php elseif ($_GET['error'] == 'no_coinciden'): ?>
            <div class="alert alert-error">❌ La nueva contraseña y la confirmación no coinciden.</div>
        <?php elseif ($_GET['error'] == 'vacio'): ?>
            <div class="alert alert-error">❌ Todos los campos son obligatorios.</div>
        <?php elseif ($_GET['error'] == 'misma_clave'): ?>
            <div class="alert alert-error">⚠️ La nueva contraseña debe ser diferente a la contraseña actual.</div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (isset($_GET['exito']) && $_GET['exito'] == 'actualizado'): ?>
        <div class="alert alert-success">✅ ¡Contraseña actualizada con éxito!</div>
    <?php endif; ?>

    <form action="procesar_cambio_password.php" method="POST">
        <div class="form-group">
            <label>Contraseña Actual:</label>
            <input type="password" name="password_actual" required placeholder="Escribe tu clave actual">
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">

        <div class="form-group">
            <label>Nueva Contraseña:</label>
            <input type="password" name="password_nueva" required placeholder="Mínimo 8 caracteres">
        </div>
        
        <div class="form-group">
            <label>Confirmar Nueva Contraseña:</label>
            <input type="password" name="password_confirmar" required placeholder="Repite la nueva clave">
        </div>
        
        <button type="submit" class="btn-guardar">💾 Actualizar Credenciales</button>
    </form>
</div>

</body>
</html>