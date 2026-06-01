<?php
// Iniciamos sesión para validar quién está intentando entrar
session_start();
include("conexion.php");

// CONTROL DE ACCESO: Si no ha iniciado sesión o el rol NO es Administrador, lo rebota al menú
if (!isset($_SESSION['rol']) || strtolower($_SESSION['rol']) !== 'administrador') {
    header("Location: menu.php?error=acceso_denegado");
    exit();
}

// Consultar todos los usuarios incluyendo el campo 'rol'
$consulta = $conexion->query("SELECT id_usuario, nombre_usuario, correo, intentos_fallidos, estado, rol FROM usuarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Módulo de Usuarios - POS Retail</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2, h3 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 30px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .badge-activo { background-color: #28a745; color: white; }
        .badge-bloqueado { background-color: #d9534f; color: white; }
        .badge-rol { background-color: #17a2b8; color: white; }
        .btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; display: inline-block; border: none; cursor: pointer; }
        .btn-desbloquear { background-color: #28a745; }
        .btn-bloquear { background-color: #ffc107; color: #212529; }
        .btn-eliminar { background-color: #dc3545; margin-left: 5px; }
        .btn-cambiar { background-color: #17a2b8; padding: 5px 10px; font-size: 12px; color: white; border-radius: 4px; }
        .btn-guardar { background-color: #007bff; padding: 10px 20px; font-size: 14px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .select-tabla { padding: 5px; border-radius: 4px; border: 1px solid #ccc; font-size: 13px; background: white; }
        .form-container { background: #f8f9fa; padding: 20px; border-radius: 6px; border: 1px solid #e9ecef; }
        .nav-link { display: inline-block; margin-bottom: 20px; color: white; background-color: #6c757d; padding: 8px 15px; text-decoration: none; font-weight: bold; border-radius: 4px; }
    </style>
    <script>
        // Confirmación de seguridad antes de borrar de la BD
        function confirmarEliminacion(id, usuario) {
            if (confirm("¿Estás seguro de que deseas ELIMINAR permanentemente al usuario '" + usuario + "'? Esta acción no se puede revertir.")) {
                window.location.href = "procesar_usuario.php?accion=eliminar&id=" + id;
            }
        }
    </script>
</head>
<body>

<div class="container">
    <a href="menu.php" class="nav-link">🏠 Menú Principal</a>
    
    <h2>Módulo: Usuarios del Sistema</h2>
    <p style="color: #666;">Panel de Control total: Gestión de accesos, modificación de roles, bloqueos preventivos y depuración de cuentas.</p>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre de Usuario</th>
                <th>Correo Electrónico</th>
                <th>Rol Actual</th>
                <th>Modificar Rol</th>
                <th>Intentos</th>
                <th>Estado Actual</th>
                <th>Acciones Operativas</th>
            </tr>
        </thead>
        <tbody>
            <?php if($consulta && $consulta->num_rows > 0): ?>
                <?php while($user = $consulta->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $user['id_usuario']; ?></td>
                    <td><strong><?php echo htmlspecialchars($user['nombre_usuario']); ?></strong></td>
                    <td><?php echo htmlspecialchars($user['correo']); ?></td>
                    <td><span class="badge badge-rol"><?php echo htmlspecialchars($user['rol']); ?></span></td>
                    
                    <td>
                        <?php if(isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] != $user['id_usuario']): ?>
                            <form action="procesar_usuario.php?accion=cambiar_rol&id=<?php echo $user['id_usuario']; ?>" method="POST" style="margin:0; display:flex; gap:5px; align-items: center;">
                                <select name="nuevo_rol" class="select-tabla" required>
                                    <option value="Cajero" <?php if($user['rol'] == 'Cajero') echo 'selected'; ?>>Cajero</option>
                                    <option value="Administrador" <?php if($user['rol'] == 'Administrador') echo 'selected'; ?>>Admin</option>
                                </select>
                                <button type="submit" class="btn btn-cambiar" title="Actualizar Rol">🔄</button>
                            </form>
                        <?php else: ?>
                            <span style="color: #999; font-size: 11px; font-style: italic;">Tu cuenta activa</span>
                        <?php endif; ?>
                    </td>
                    
                    <td><?php echo $user['intentos_fallidos']; ?> / 3</td>
                    <td>
                        <?php if($user['estado'] == 'Activo'): ?>
                            <span class="badge badge-activo">Activo</span>
                        <?php else: ?>
                            <span class="badge badge-bloqueado">Bloqueado</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($user['estado'] == 'Bloqueado'): ?>
                            <a href="procesar_usuario.php?accion=desbloquear&id=<?php echo $user['id_usuario']; ?>" class="btn btn-desbloquear">✅ Desbloquear</a>
                        <?php else: ?>
                            <?php if(isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] != $user['id_usuario']): ?>
                                <a href="procesar_usuario.php?accion=bloquear&id=<?php echo $user['id_usuario']; ?>" class="btn btn-bloquear">🔒 Bloquear</a>
                            <?php else: ?>
                                <span style="color: #666; font-size: 12px; font-style: italic;">Sin acciones</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if(isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] != $user['id_usuario']): ?>
                            <button onclick="confirmarEliminacion(<?php echo $user['id_usuario']; ?>, '<?php echo htmlspecialchars($user['nombre_usuario']); ?>')" class="btn btn-eliminar">❌ Eliminar</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: #999;">No hay usuarios registrados en el sistema.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="form-container">
        <h3>➕ Registrar Nuevo Usuario</h3>
        <form action="procesar_usuario.php?accion=crear" method="POST">
            <div class="form-group">
                <label>Nombre de Usuario (Login):</label>
                <input type="text" name="username" required placeholder="Ejemplo: andres_osorio">
            </div>
            <div class="form-group">
                <label>Correo Electrónico (Para recuperación):</label>
                <input type="email" name="correo" required placeholder="ejemplo@correo.com">
            </div>
            <div class="form-group">
                <label>Contraseña Acceso:</label>
                <input type="password" name="password" required placeholder="Mínimo 8 caracteres, mayúsculas y especiales">
            </div>
            <div class="form-group">
                <label>Rol del Usuario en el POS:</label>
                <select name="rol" required>
                    <option value="Cajero">Cajero</option>
                    <option value="Administrador">Administrador</option>
                </select>
            </div>
            <button type="submit" class="btn btn-guardar">💾 Guardar Usuario</button>
        </form>
    </div>
</div>

</body>
</html>