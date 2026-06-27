<?php
// views/dashboard.php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

$total_clientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$total_prestamos = $pdo->query("SELECT COUNT(*) FROM prestamos WHERE estado IN ('activo', 'aprobado')")->fetchColumn();
$total_mora = $pdo->query("SELECT COUNT(*) FROM prestamos WHERE estado = 'mora'")->fetchColumn();
$total_prestado = $pdo->query("SELECT COALESCE(SUM(monto_prestado), 0) FROM prestamos WHERE estado IN ('activo', 'aprobado', 'mora')")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistema de Préstamos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<script src="../assets/js/dashboard.js"></script>
<body>
    <div class="app-container">
        <!-- Top Bar -->
        <header class="topbar">
            <div class="logo">
                <h1>Sistema de <span>Préstamos</span></h1>
            </div>
            <div class="user-area">
                <span class="user-name"><?= htmlspecialchars($_SESSION['nombre_usuario']) ?></span>
                <span class="user-role"><?= htmlspecialchars($_SESSION['rol']) ?></span>
                <div class="avatar"><?= strtoupper(substr($_SESSION['nombre_usuario'], 0, 1)) ?></div>
                <a href="../controllers/logout_controller.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </header>

        <!-- Navegación -->
        <nav class="navbar">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="clientes.php">Clientes</a>
            <a href="prestamos.php">Préstamos</a>
            <a href="pagos.php">Pagos</a>
            <a href="garantias.php">Garantías</a>
            <a href="reportes.php">Reportes</a>
            <?php if ($_SESSION['rol'] === 'administrador'): ?>
                <a href="usuarios.php">Usuarios</a>
            <?php endif; ?>
        </nav>

        <!-- Contenido -->
        <main class="main-content">
            <div class="cards-grid">
                <div class="card">
                    <div class="card-number"><?= $total_clientes ?></div>
                    <div class="card-label">Clientes Registrados</div>
                </div>
                <div class="card">
                    <div class="card-number"><?= $total_prestamos ?></div>
                    <div class="card-label">Préstamos Activos</div>
                </div>
                <div class="card">
                    <div class="card-number"><?= $total_mora ?></div>
                    <div class="card-label">En Mora</div>
                </div>
                <div class="card">
                    <div class="card-number"><?= number_format($total_prestado, 2) ?> Bs</div>
                    <div class="card-label">Total Prestado</div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer">
            Sistema de Gestión de Préstamos v2.0 | La Paz - Bolivia
        </footer>
    </div>
</body>
</html>