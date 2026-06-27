<?php
// index.php - Punto de entrada del sistema
// Redirige automáticamente al login

// Si el usuario ya inició sesión, ir al dashboard
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: views/dashboard.php');
    exit();
}

// Si no ha iniciado sesión, ir al login
header('Location: views/login.php');
exit();
?>