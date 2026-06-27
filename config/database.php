<?php
// ============================================================
// Archivo: config/database.php
// Descripción: Configuración de la conexión a la base de datos.
// ============================================================

// --- Configuración de la base de datos ---
$host = 'localhost';
$dbname = 'sistema_prestamos';
$username = 'root';
$password = '';

// --- Intento de conexión con PDO (seguro y recomendado) ---
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configurar PDO para que lance excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Configurar PDO para que devuelva arrays asociativos por defecto
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si falla la conexión, detener la ejecución y mostrar el error
    die("❌ Error de conexión a la base de datos: " . $e->getMessage());
}

// --- Función de ayuda para depuración (opcional) ---
function debug($data) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}
?>