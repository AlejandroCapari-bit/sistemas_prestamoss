<?php
// controllers/logout_controller.php
// Cierra la sesión del usuario
session_start();

// Destruir todas las variables de sesión
$_SESSION = array();
session_destroy();

// Redirigir al login
header('Location: ../views/login.php?info=Sesión cerrada correctamente.');
exit();
?>