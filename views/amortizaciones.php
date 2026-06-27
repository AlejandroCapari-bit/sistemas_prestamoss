<?php
// views/amortizaciones.php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

$id_prestamo = (int)$_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT p.*, c.nombre_completo, c.apellidos FROM prestamos p JOIN clientes c ON p.id_cliente = c.id_cliente WHERE p.id_prestamo = ?");
$stmt->execute([$id_prestamo]);
$prestamo = $stmt->fetch();

if (!$prestamo) {
    header('Location: prestamos.php?error=Préstamo no encontrado');
    exit();
}

$amortizaciones = $pdo->prepare("SELECT * FROM amortizaciones WHERE id_prestamo = ? ORDER BY numero_periodo");
$amortizaciones->execute([$id_prestamo]);
$cronograma = $amortizaciones->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cronograma | Sistema de Préstamos</title>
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
            <a href="prestamos.php" class="active">Préstamos</a>
            <a href="pagos.php">Pagos</a>
            <a href="garantias.php">Garantías</a>
            <a href="reportes.php">Reportes</a>
            <?php if ($_SESSION['rol'] === 'administrador'): ?>
                <a href="usuarios.php">Usuarios</a>
            <?php endif; ?>
        </nav>

        <main class="main-content">
            <div style="background:var(--gray-50); border:1px solid var(--gray-200); border-radius:var(--radius); padding:20px 24px; margin-bottom:24px;">
                <h2 style="font-size:18px; font-weight:600; color:var(--gray-800);">Préstamo #<?= $id_prestamo ?></h2>
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px,1fr)); gap:12px; margin-top:8px;">
                    <p><strong>Cliente:</strong> <?= htmlspecialchars($prestamo['nombre_completo'] . ' ' . $prestamo['apellidos']) ?></p>
                    <p><strong>Monto:</strong> <?= number_format($prestamo['monto_prestado'], 2) ?> Bs</p>
                    <p><strong>Tasa:</strong> <?= $prestamo['tasa_interes_anual'] ?>%</p>
                    <p><strong>Plazo:</strong> <?= $prestamo['plazo_meses'] ?> meses</p>
                    <p><strong>Estado:</strong> <span class="status <?= $prestamo['estado'] ?>"><?= strtoupper($prestamo['estado']) ?></span></p>
                </div>
                <a href="prestamos.php" class="btn-view" style="display:inline-block; margin-top:12px;">← Volver a Préstamos</a>
            </div>

            <div class="table-container">
                <div class="table-header"><h2>Cronograma de Pagos (Sistema Americano)</h2></div>
                <div class="table-wrapper">
                    <table>
                        <thead><tr><th>N°</th><th>Periodo</th><th>Interés a Pagar</th><th>Capital a Pagar</th><th>Saldo Capital</th><th>Estado</th></tr></thead>
                        <tbody>
                            <?php if (count($cronograma) > 0): ?>
                                <?php foreach ($cronograma as $c): ?>
                                <tr>
                                    <td><?= $c['numero_periodo'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($c['fecha_inicio'])) ?> - <?= date('d/m/Y', strtotime($c['fecha_fin'])) ?></td>
                                    <td><?= number_format($c['interes_a_pagar'], 2) ?> Bs</td>
                                    <td><?= number_format($c['capital_a_pagar'], 2) ?> Bs</td>
                                    <td><?= number_format($c['saldo_capital'], 2) ?> Bs</td>
                                    <td><span class="status <?= $c['estado'] ?>"><?= strtoupper($c['estado']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center;">No hay amortizaciones registradas.</td></tr>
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