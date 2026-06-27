<?php
// views/reportes.php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

$total_prestamos = $pdo->query("SELECT COUNT(*) FROM prestamos")->fetchColumn();

$estados = ['activo', 'mora', 'cancelado', 'solicitado', 'aprobado'];
$estadisticas = [];
foreach ($estados as $estado) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM prestamos WHERE estado = ?");
    $stmt->execute([$estado]);
    $estadisticas[$estado] = $stmt->fetchColumn();
}

$total_prestado = $pdo->query("SELECT COALESCE(SUM(monto_prestado), 0) FROM prestamos WHERE estado IN ('activo', 'aprobado', 'mora')")->fetchColumn();
$total_intereses = $pdo->query("SELECT COALESCE(SUM(total_interes_pagado), 0) FROM prestamos")->fetchColumn();
$clientes_activos = $pdo->query("SELECT COUNT(DISTINCT id_cliente) FROM prestamos WHERE estado IN ('activo', 'aprobado', 'mora')")->fetchColumn();

$filtro_estado = $_GET['estado'] ?? 'todos';
$sql = "SELECT p.*, c.nombre_completo, c.apellidos, c.telefono FROM prestamos p JOIN clientes c ON p.id_cliente = c.id_cliente ";
if ($filtro_estado !== 'todos') {
    $sql .= " WHERE p.estado = ?";
}
$sql .= " ORDER BY p.id_prestamo DESC";
$stmt = $pdo->prepare($sql);
if ($filtro_estado !== 'todos') {
    $stmt->execute([$filtro_estado]);
} else {
    $stmt->execute();
}
$prestamos = $stmt->fetchAll();

$top_deudores = $pdo->query("SELECT c.id_cliente, c.nombre_completo, c.apellidos, c.telefono, COUNT(p.id_prestamo) as total_prestamos, COALESCE(SUM(p.monto_prestado), 0) as total_deuda FROM clientes c JOIN prestamos p ON c.id_cliente = p.id_cliente WHERE p.estado IN ('activo', 'aprobado', 'mora') GROUP BY c.id_cliente ORDER BY total_deuda DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes | Sistema de Préstamos</title>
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
            <a href="reportes.php" class="active">Reportes</a>
            <?php if ($_SESSION['rol'] === 'administrador'): ?>
                <a href="usuarios.php">Usuarios</a>
            <?php endif; ?>
        </nav>

        <main class="main-content">
            <div class="cards-grid">
                <div class="card"><div class="card-number"><?= $total_prestamos ?></div><div class="card-label">Total Préstamos</div></div>
                <div class="card"><div class="card-number"><?= number_format($total_prestado, 2) ?> Bs</div><div class="card-label">Total Prestado</div></div>
                <div class="card"><div class="card-number"><?= number_format($total_intereses, 2) ?> Bs</div><div class="card-label">Intereses Cobrados</div></div>
                <div class="card"><div class="card-number"><?= $clientes_activos ?></div><div class="card-label">Clientes Activos</div></div>
                <div class="card"><div class="card-number"><?= $estadisticas['mora'] ?? 0 ?></div><div class="card-label">En Mora</div></div>
                <div class="card"><div class="card-number"><?= $estadisticas['cancelado'] ?? 0 ?></div><div class="card-label">Cancelados</div></div>
            </div>

            <div class="filters">
                <a href="?estado=todos" class="<?= $filtro_estado === 'todos' ? 'active' : '' ?>">Todos</a>
                <a href="?estado=solicitado" class="<?= $filtro_estado === 'solicitado' ? 'active' : '' ?>">Solicitados</a>
                <a href="?estado=aprobado" class="<?= $filtro_estado === 'aprobado' ? 'active' : '' ?>">Aprobados</a>
                <a href="?estado=activo" class="<?= $filtro_estado === 'activo' ? 'active' : '' ?>">Activos</a>
                <a href="?estado=mora" class="<?= $filtro_estado === 'mora' ? 'active' : '' ?>">Mora</a>
                <a href="?estado=cancelado" class="<?= $filtro_estado === 'cancelado' ? 'active' : '' ?>">Cancelados</a>
            </div>

            <div class="table-container">
                <div class="table-header"><h2>Lista de Préstamos</h2></div>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>ID</th><th>Cliente</th><th>Teléfono</th><th>Monto</th><th>Interés</th><th>Plazo</th><th>Estado</th></tr></thead>
                        <tbody>
                            <?php if (count($prestamos) > 0): ?>
                                <?php foreach ($prestamos as $p): ?>
                                <tr>
                                    <td>#<?= $p['id_prestamo'] ?></td>
                                    <td><?= htmlspecialchars($p['nombre_completo'] . ' ' . $p['apellidos']) ?></td>
                                    <td><?= $p['telefono'] ?? '-' ?></td>
                                    <td><?= number_format($p['monto_prestado'], 2) ?> Bs</td>
                                    <td><?= $p['tasa_interes_anual'] ?>%</td>
                                    <td><?= $p['plazo_meses'] ?> meses</td>
                                    <td><span class="status <?= $p['estado'] ?>"><?= strtoupper($p['estado']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" style="text-align:center;">No hay préstamos en esta categoría.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-container">
                <div class="table-header"><h2>Top Clientes con Mayor Deuda</h2></div>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>#</th><th>Cliente</th><th>Teléfono</th><th>Préstamos</th><th>Deuda Total</th></tr></thead>
                        <tbody>
                            <?php if (count($top_deudores) > 0): ?>
                                <?php $i = 1; foreach ($top_deudores as $d): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($d['nombre_completo'] . ' ' . $d['apellidos']) ?></td>
                                    <td><?= $d['telefono'] ?? '-' ?></td>
                                    <td><?= $d['total_prestamos'] ?></td>
                                    <td><?= number_format($d['total_deuda'], 2) ?> Bs</td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" style="text-align:center;">No hay datos disponibles.</td></tr>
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