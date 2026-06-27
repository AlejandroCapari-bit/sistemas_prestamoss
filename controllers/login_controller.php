<?php
// controllers/login_controller.php
session_start();

// Incluir la conexión a la base de datos
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
    $contraseña = trim($_POST['contraseña'] ?? '');
    
    if (empty($nombre_usuario) || empty($contraseña)) {
        header('Location: ../views/login.php?error=Completa todos los campos.');
        exit();
    }
    
    try {
        // Buscar usuario por nombre de usuario
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nombre_usuario = :usuario");
        $stmt->execute([':usuario' => $nombre_usuario]);
        $usuario = $stmt->fetch();
        
        // Verificar si el usuario existe
        if (!$usuario) {
            header('Location: ../views/login.php?error=Usuario no encontrado.');
            exit();
        }
        
        // --- VERIFICACIÓN DE CONTRASEÑA CON password_verify() ---
        // Esto compara la contraseña ingresada con el hash almacenado
        if (password_verify($contraseña, $usuario['contraseña_hash'])) {
            
            // AUTENTICACIÓN EXITOSA
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
            $_SESSION['rol'] = $usuario['rol'];
            
            // Actualizar último acceso
            $update = $pdo->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = :id");
            $update->execute([':id' => $usuario['id_usuario']]);
            
            header('Location: ../views/dashboard.php');
            exit();
            
        } else {
            // Contraseña incorrecta
            header('Location: ../views/login.php?error=Contraseña incorrecta.');
            exit();
        }
        
    } catch (PDOException $e) {
        header('Location: ../views/login.php?error=Error en el sistema: ' . $e->getMessage());
        exit();
    }
    
} else {
    header('Location: ../views/login.php');
    exit();
}
?>