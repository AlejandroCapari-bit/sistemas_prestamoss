<?php
// generar_hash.php - Genera un hash seguro para la contraseña
echo "<h1>🔐 Generador de Hash</h1>";

// La contraseña que quieres usar
$password = '123456';

// Generar el hash con bcrypt
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<p><strong>Contraseña ingresada:</strong> " . $password . "</p>";
echo "<p><strong>Hash generado:</strong> </p>";
echo "<p style='background:#f0f0f0; padding:15px; border-radius:8px; word-break:break-all; font-family:monospace;'>" . $hash . "</p>";

echo "<hr>";
echo "<h3>📋 Instrucciones:</h3>";
echo "<ol>";
echo "<li>Copia el hash de arriba (todo el texto largo que empieza con <strong>$2y$10$</strong>)</li>";
echo "<li>Ve a phpMyAdmin → tabla <strong>usuarios</strong> → edita el usuario <strong>admin</strong></li>";
echo "<li>Pega el hash en el campo <strong>contraseña_hash</strong></li>";
echo "<li>Guarda y prueba el login con <strong>admin / 123456</strong></li>";
echo "</ol>";

echo "<p><a href='views/login.php'>🔐 Ir al Login</a></p>";
?>