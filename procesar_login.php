<?php
// Iniciamos sesión en PHP para recordar que el usuario ya entró
session_start();

// Conectamos a la base de datos
include("conexion.php");

// Recibimos los datos que el usuario escribió en el formulario
$usuario_ingresado = $_POST['usuario'];
$password_ingresado = $_POST['password'];

// Buscamos al usuario en la base de datos
$consulta = $conexion->query("SELECT * FROM usuarios WHERE nombre_usuario = '$usuario_ingresado'");

// ESTILO CSS EN VARIABLE PARA REUTILIZAR EN LOS MENSAJES DE ERROR
$estilos_error = "
<style>
    body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
    .error-box { background: white; padding: 35px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align: center; max-width: 450px; border-top: 4px solid #d9534f; }
    h3 { color: #d9534f; margin-top: 0; font-size: 22px; }
    p { color: #555; line-height: 1.6; font-size: 15px; }
    .btn-regresar { display: inline-block; background-color: #007bff; color: white; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold; margin-top: 20px; transition: background-color 0.2s; }
    .btn-regresar:hover { background-color: #0056b3; }
</style>
";

if ($consulta->num_rows > 0) {
    // El usuario sí existe, pasamos sus datos a una variable
    $usuario = $consulta->fetch_assoc();
    
    // 1. REGLA: Verificar si el usuario ya está bloqueado
    if ($usuario['estado'] == 'Bloqueado') {
        die($estilos_error . "
        <div class='error-box'>
            <h3>🔒 Cuenta Bloqueada</h3>
            <p>Lo sentimos, este usuario está <strong>BLOQUEADO</strong> por superar los 3 intentos fallidos establecidos por seguridad.</p>
            <p style='color: #777; font-size: 13px;'>Por favor, contacta al administrador del sistema para restablecer tu acceso.</p>
            <a href='index.php' class='btn-regresar'>⬅️ Volver al Login</a>
        </div>
        ");
    }

    // 2. REGLA: Verificar si la contraseña es correcta
    if (password_verify($password_ingresado, $usuario['contrasena'])) {
        
        // Si la contraseña es correcta, limpiamos los intentos fallidos a 0
        $conexion->query("UPDATE usuarios SET intentos_fallidos = 0 WHERE nombre_usuario = '$usuario_ingresado'");
        
        // Guardamos los datos clave en la sesión para los candados
        $_SESSION['usuario'] = $usuario['nombre_usuario'];
        $_SESSION['id_usuario'] = $usuario['id_usuario']; 
        $_SESSION['rol'] = $usuario['rol'];               
        
        // ¡ÉXITO! Redirigimos de forma automática al Menú Principal
        header("Location: menu.php");
        exit();
        
    } else {
        // Si la contraseña es INCORRECTA, sumamos 1 al contador de intentos fallidos
        $nuevos_intentos = $usuario['intentos_fallidos'] + 1;
        
        if ($nuevos_intentos >= 3) {
            // Si llegó a 3 intentos, lo bloqueamos
            $conexion->query("UPDATE usuarios SET intentos_fallidos = $nuevos_intentos, estado = 'Bloqueado' WHERE nombre_usuario = '$usuario_ingresado'");
            die($estilos_error . "
            <div class='error-box'>
                <h3>🚨 ¡Límite Alcanzado!</h3>
                <p>Contraseña incorrecta. Has alcanzado el límite máximo de <strong>3 intentos fallidos</strong>.</p>
                <p style='color: #c9302c; font-weight: bold;'>TU USUARIO HA SIDO BLOQUEADO.</p>
                <a href='index.php' class='btn-regresar'>⬅️ Volver al Login</a>
            </div>
            ");
        } else {
            // Si lleva menos de 3, solo le avisamos cuántos lleva
            $conexion->query("UPDATE usuarios SET intentos_fallidos = $nuevos_intentos WHERE nombre_usuario = '$usuario_ingresado'");
            
            // Calculamos cuántos le quedan para informarle bien
            $intentos_restantes = 3 - $nuevos_intentos;
            
            die($estilos_error . "
            <div class='error-box' style='border-top-color: #f0ad4e;'>
                <h3 style='color: #f0ad4e;'>⚠️ Contraseña Incorrecta</h3>
                <p>Las credenciales ingresadas no coinciden con nuestros registros.</p>
                <p>Este es tu intento fallido número <strong>$nuevos_intentos de 3</strong>.</p>
                <p style='color: #777; font-size: 13px;'>Te quedan $intentos_restantes intento(s) antes de que la cuenta se bloquee.</p>
                <a href='index.php' class='btn-regresar' style='background-color: #f0ad4e;'>Intentar de Nuevo</a>
            </div>
            ");
        }
    }

} else {
    // Si el usuario ni siquiera existe en la base de datos
    die($estilos_error . "
    <div class='error-box'>
        <h3>❌ Usuario No Registrado</h3>
        <p>El nombre de usuario ingresado no existe en el sistema.</p>
        <p style='color: #777; font-size: 13px;'>Verifica que esté bien escrito o solicita tu registro al administrador.</p>
        <a href='index.php' class='btn-regresar'>⬅️ Volver al Login</a>
    </div>
    ");
}
?>