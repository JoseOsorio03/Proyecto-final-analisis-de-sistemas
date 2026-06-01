<?php
session_start();
include("conexion.php");

// Seguridad básica: Si no está logueado, no hace nada
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

// Validar que los datos viajen por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_actual = $_POST['password_actual'];
    $password_nueva = $_POST['password_nueva'];
    $password_confirmar = $_POST['password_confirmar'];
    $usuario_sesion = $_SESSION['usuario'];

    // 1. VALIDACIÓN: Que ningún campo vaya vacío
    if (empty($password_actual) || empty($password_nueva) || empty($password_confirmar)) {
        header("Location: cambiar_password.php?error=vacio");
        exit();
    }

    // 2. VALIDACIÓN: Que la nueva contraseña y su confirmación sean exactamente iguales
    if ($password_nueva !== $password_confirmar) {
        header("Location: cambiar_password.php?error=no_coinciden");
        exit();
    }

    // ======================================================================
    // NUEVA REGLA DE SEGURIDAD: Que la contraseña nueva NO sea igual a la actual
    // ======================================================================
    if ($password_actual === $password_nueva) {
        header("Location: cambiar_password.php?error=misma_clave");
        exit();
    }
    // ======================================================================

    // 3. CONSULTA: Traer la contraseña encriptada actual desde la base de datos
    $consulta = $conexion->query("SELECT contrasena FROM usuarios WHERE nombre_usuario = '$usuario_sesion'");
    $usuario = $consulta->fetch_assoc();

    // 4. VALIDACIÓN: Verificar si la contraseña actual que escribió coincide con la de la BD
    if (password_verify($password_actual, $usuario['contrasena'])) {
        
        // Si todo está correcto, encriptamos la nueva contraseña de forma segura
        $password_encriptada_nueva = password_hash($password_nueva, PASSWORD_DEFAULT);
        
        // Ejecutamos la actualización del registro de la sesión activa
        $conexion->query("UPDATE usuarios SET contrasena = '$password_encriptada_nueva' WHERE nombre_usuario = '$usuario_sesion'");
        
        // Redirigimos mostrando el mensaje verde de éxito
        header("Location: cambiar_password.php?exito=actualizado");
        exit();

    } else {
        // Si puso mal su clave original, lo regresamos con error
        header("Location: cambiar_password.php?error=clave_incorrecta");
        exit();
    }
} else {
    header("Location: menu.php");
    exit();
}
?>