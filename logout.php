<?php
session_start(); // Unirse a la sesión actual
session_unset(); // Liberar todas las variables de sesión instaladas
session_destroy(); // Destruir la sesión por completo

header("Location: index.php");
exit();
?>