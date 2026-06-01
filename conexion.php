<?php
$host = "localhost";
$usuario = "root";
$password = ""; // Por defecto en XAMPP viene vacío
$bd = "pos_retail";

// Crear la conexión
$conexion = new mysqli($host, $usuario, $password, $bd);
// Verificar si hay algún error en la conexión
if ($conexion->connect_error) {
    die("Error al conectar con la base de datos: " . $conexion->connect_error);
}

// Configurar para que acepte tildes y caracteres especiales correctamente
$conexion->set_charset("utf8");
?>