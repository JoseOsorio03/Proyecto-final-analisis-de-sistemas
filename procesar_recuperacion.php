<?php
include("conexion.php");

$usuario_ingresado = $_POST['usuario'];

// Buscamos si el usuario existe
$consulta = $conexion->query("SELECT correo FROM usuarios WHERE nombre_usuario = '$usuario_ingresado'");

if ($consulta->num_rows > 0) {
    $datos = $consulta->fetch_assoc();
    $correo_usuario = $datos['correo'];
    
    // Ocultamos parte del correo por privacidad (ej: tu_co***@miumg.edu.gt)
    $partes = explode("@", $correo_usuario);
    $nombre_oculto = substr($partes[0], 0, 4) . str_repeat("*", 3);
    $correo_formateado = $nombre_oculto . "@" . $partes[1];

    echo "<h3>Proceso de Recuperación</h3>";
    echo "Se ha enviado un enlace de restauración al correo registrado: <strong>" . $correo_formateado . "</strong>.<br><br>";
    echo "Por favor, revisa tu bandeja de entrada.<br><br>";
    echo "<a href='index.php'>Regresar al Login</a>";
} else {
    echo "El usuario ingresado no existe en el sistema.<br><br>";
    echo "<a href='recuperar.php'>Intentar de nuevo</a>";
}
?>