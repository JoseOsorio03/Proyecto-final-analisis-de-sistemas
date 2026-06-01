<?php
// Iniciamos sesión para verificar permisos antes de impactar la BD
session_start();
include("conexion.php");

// Seguridad estricta: Si el rol no es administrador, bloquea el script de inmediato
if (!isset($_SESSION['rol']) || strtolower($_SESSION['rol']) !== 'administrador') {
    header("Location: menu.php?error=acceso_denegado");
    exit();
}

if (!isset($_GET['accion'])) {
    header("Location: crear_usuario.php");
    exit();
}

$accion = $_GET['accion'];

// ACCIÓN 1: DESBLOQUEAR USUARIO
if ($accion == 'desbloquear') {
    $id_usuario = intval($_GET['id']);
    $conexion->query("UPDATE usuarios SET estado = 'Activo', intentos_fallidos = 0 WHERE id_usuario = $id_usuario");
    header("Location: crear_usuario.php");
    exit();
}

// ACCIÓN 2: BLOQUEAR USUARIO
if ($accion == 'bloquear') {
    $id_usuario = intval($_GET['id']);
    $conexion->query("UPDATE usuarios SET estado = 'Bloqueado' WHERE id_usuario = $id_usuario");
    header("Location: crear_usuario.php");
    exit();
}

// ACCIÓN 3: CREAR NUEVO USUARIO
if ($accion == 'crear') {
    $username = $_POST['username'];
    $correo = $_POST['correo'];
    $password_plana = $_POST['password'];
    $rol = $_POST['rol'];

    $password_encriptada = password_hash($password_plana, PASSWORD_DEFAULT);

    $conexion->query("INSERT INTO usuarios (nombre_usuario, contrasena, correo, intentos_fallidos, estado, rol) 
                      VALUES ('$username', '$password_encriptada', '$correo', 0, 'Activo', '$rol')");
    
    header("Location: crear_usuario.php");
    exit();
}

// ACCIÓN 4: CAMBIAR EL ROL DE UN USUARIO EXISTENTE
if ($accion == 'cambiar_rol') {
    $id_usuario = intval($_GET['id']);
    $nuevo_rol = $_POST['nuevo_rol'];
    
    // Actualiza la columna 'rol' con el nuevo valor enviado desde el select de la tabla
    $conexion->query("UPDATE usuarios SET rol = '$nuevo_rol' WHERE id_usuario = $id_usuario");
    header("Location: crear_usuario.php");
    exit();
}

// ACCIÓN 5: ELIMINAR EL USUARIO TOTALMENTE DE LA BD
if ($accion == 'eliminar') {
    $id_usuario = intval($_GET['id']);
    
    // Ejecuta la sentencia DELETE usando el ID único del registro
    $conexion->query("DELETE FROM usuarios WHERE id_usuario = $id_usuario");
    header("Location: crear_usuario.php");
    exit();
}
?>