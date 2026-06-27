<?php
// views/usuarios.php - Gestión de Usuarios (con cambio de roles)
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'administrador') {
    header('Location: dashboard.php');
    exit();
}

require_once '../config/database.php';

// Registrar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_usuario'])) {
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $correo = trim($_POST['correo']);
    $contraseña = password_hash(trim($_POST['contraseña']), PASSWORD_DEFAULT);
    $rol = $_POST['rol'];

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_usuario, correo, contraseña_hash, rol) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre_usuario, $correo, $contraseña, $rol]);
        $mensaje = 'Usuario registrado exitosamente.';
    } catch (PDOException $e) {
        $errores[] = 'Error al registrar: ' . $e->getMessage();
    }
}

// Cambiar rol
if (isset($_GET['cambiar_rol'])) {
    $id = (int)$_GET['cambiar_rol'];
    $nuevo_rol = $_GET['rol'] ?? 'usuario';
    
    if ($id == $_SESSION['usuario_id']) {
        $errores[] = 'No puedes cambiar tu propio rol.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE usuarios SET rol = ? WHERE id_usuario = ?");
            $stmt->execute([$nuevo_rol, $id]);
            $mensaje = 'Rol actualizado correctamente.';
        } catch (PDOException $e) {
            $errores[] = 'Error al actualizar: ' . $e->getMessage();
        }
    }
}

// Eliminar usuario
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    if ($id == $_SESSION['usuario_id']) {
        $errores[] = 'No puedes eliminar tu propio usuario.';
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
            $stmt->execute([$id]);
            $mensaje = 'Usuario eliminado correctamente.';
        } catch (PDOException $e) {
            $errores[] = 'Error al eliminar: ' . $e->getMessage();
        }
    }
}

$usuarios = $pdo->query("SELECT id_usuario, nombre_usuario, correo, rol FROM usuarios ORDER BY id_usuario DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | Sistema de Préstamos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>
    <div class="app-container">
        <header class="topbar">
            <div class="logo"><h1>Sistema de <span>Préstamos</span></h1></div>
            <div class="user-area">
                <span class="user-name"><?= htmlspecialchars($_SESSION['nombre_usuario']) ?></span>
                <span class="user-role"><?= htmlspecialchars($_SESSION['rol']) ?></span>
                <div class="avatar"><?= strtoupper(substr($_SESSION['nombre_usuario'], 0, 1)) ?></div>
                <a href="../controllers/logout_controller.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </header>

        <nav class="navbar">
            <a href="dashboard.php">Dashboard</a>
            <a href="clientes.php">Clientes</a>
            <a href="prestamos.php">Préstamos</a>
            <a href="pagos.php">Pagos</a>
            <a href="garantias.php">Garantías</a>
            <a href="reportes.php">Reportes</a>
            <a href="usuarios.php" class="active">Usuarios</a>
        </nav>

        <main class="main-content">
            <?php if (isset($mensaje)): ?>
                <div class="alert alert-success"><?= $mensaje ?></div>
            <?php endif; ?>
            <?php if (!empty($errores)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errores as $error): ?>
                        <p style="margin:0;"><?= $error ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Formulario de registro -->
            <div class="form-section">
                <h2>Registrar Nuevo Usuario</h2>
                <form method="POST">
                    <div class="form-grid">
                        <div>
                            <label>Usuario *</label>
                            <input type="text" name="nombre_usuario" required>
                        </div>
                        <div>
                            <label>Correo *</label>
                            <input type="email" name="correo" required>
                        </div>
                        <div>
                            <label>Contraseña *</label>
                            <input type="password" name="contraseña" required>
                        </div>
                        <div>
                            <label>Rol *</label>
                            <select name="rol" required>
                                <option value="administrador">Administrador</option>
                                <option value="usuario" selected>Usuario</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="registrar_usuario" class="btn-primary">Registrar Usuario</button>
                </form>
            </div>

            <!-- Tabla de usuarios -->
            <div class="table-container">
                <div class="table-header"><h2>Lista de Usuarios</h2></div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($usuarios) > 0): ?>
                                <?php foreach ($usuarios as $u): ?>
                                <tr>
                                    <td><?= $u['id_usuario'] ?></td>
                                    <td><?= htmlspecialchars($u['nombre_usuario']) ?></td>
                                    <td><?= htmlspecialchars($u['correo']) ?></td>
                                    <td>
                                        <span class="status <?= $u['rol'] === 'administrador' ? 'activo' : 'solicitado' ?>">
                                            <?= $u['rol'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($u['id_usuario'] != $_SESSION['usuario_id']): ?>
                                            <?php if ($u['rol'] === 'administrador'): ?>
                                                <a href="usuarios.php?cambiar_rol=<?= $u['id_usuario'] ?>&rol=usuario" 
                                                   onclick="return confirm('¿Cambiar a Usuario normal?')" 
                                                   class="btn-edit" style="background:#fef3c7; color:#92400e;">
                                                    Hacer Usuario
                                                </a>
                                            <?php else: ?>
                                                <a href="usuarios.php?cambiar_rol=<?= $u['id_usuario'] ?>&rol=administrador" 
                                                   onclick="return confirm('¿Cambiar a Administrador?')" 
                                                   class="btn-edit">
                                                    Hacer Admin
                                                </a>
                                            <?php endif; ?>
                                            <a href="usuarios.php?eliminar=<?= $u['id_usuario'] ?>" 
                                               onclick="return confirm('¿Eliminar este usuario?')" 
                                               class="btn-delete">
                                                Eliminar
                                            </a>
                                        <?php else: ?>
                                            <span style="font-size:12px; color:var(--gray-400);">(Tu usuario)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" style="text-align:center;">No hay usuarios registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <footer class="footer">
            Sistema de Gestión de Préstamos v2.0 | La Paz - Bolivia
        </footer>
    </div>
</body>
</html>