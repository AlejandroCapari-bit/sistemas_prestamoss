<?php
// views/prestamos.php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $id_cliente = (int)$_POST['id_cliente'];
    $monto_prestado = (float)$_POST['monto_prestado'];
    $tasa_interes_anual = (float)$_POST['tasa_interes_anual'];
    $plazo_meses = (int)$_POST['plazo_meses'];
    $fecha_desembolso = $_POST['fecha_desembolso'];
    $fecha_vencimiento_capital = date('Y-m-d', strtotime("+$plazo_meses months", strtotime($fecha_desembolso)));

    try {
        $stmt = $pdo->prepare("INSERT INTO prestamos (id_cliente, monto_prestado, tasa_interes_anual, plazo_meses, fecha_desembolso, fecha_vencimiento_capital, estado) VALUES (?, ?, ?, ?, ?, ?, 'activo')");
        $stmt->execute([$id_cliente, $monto_prestado, $tasa_interes_anual, $plazo_meses, $fecha_desembolso, $fecha_vencimiento_capital]);
        $id_prestamo = $pdo->lastInsertId();

        $interes_mensual = ($monto_prestado * ($tasa_interes_anual / 100)) / 12;
        for ($i = 1; $i <= $plazo_meses; $i++) {
            $fecha_inicio = date('Y-m-d', strtotime("+" . ($i - 1) . " months", strtotime($fecha_desembolso)));
            $fecha_fin = date('Y-m-d', strtotime("+$i months", strtotime($fecha_desembolso)));
            $es_ultimo = ($i == $plazo_meses);
            $capital_a_pagar = $es_ultimo ? $monto_prestado : 0;
            $saldo_capital = $es_ultimo ? 0 : $monto_prestado;

            $stmt2 = $pdo->prepare("INSERT INTO amortizaciones (id_prestamo, numero_periodo, fecha_inicio, fecha_fin, interes_a_pagar, capital_a_pagar, saldo_capital) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt2->execute([$id_prestamo, $i, $fecha_inicio, $fecha_fin, $interes_mensual, $capital_a_pagar, $saldo_capital]);
        }

        $mensaje = 'Préstamo registrado exitosamente. ID: ' . $id_prestamo;
    } catch (PDOException $e) {
        $errores[] = 'Error al registrar: ' . $e->getMessage();
    }
}

$prestamos = $pdo->query("SELECT p.*, c.nombre_completo FROM prestamos p JOIN clientes c ON p.id_cliente = c.id_cliente ORDER BY p.id_prestamo DESC")->fetchAll();
$clientes = $pdo->query("SELECT id_cliente, nombre_completo, apellidos FROM clientes ORDER BY nombre_completo")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Préstamos | Sistema de Préstamos</title>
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

            <div class="form-section">
                <h2>Registrar Nuevo Préstamo (Sistema Americano)</h2>
                <form method="POST">
                    <div class="form-grid">
                        <div>
                            <label>Cliente *</label>
                            <select name="id_cliente" required>
                                <option value="">Selecciona...</option>
                                <?php foreach ($clientes as $c): ?>
                                    <option value="<?= $c['id_cliente'] ?>"><?= htmlspecialchars($c['nombre_completo'] . ' ' . $c['apellidos']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label>Monto Prestado (Bs) *</label>
                            <input type="number" step="0.01" name="monto_prestado" required>
                        </div>
                        <div>
                            <label>Tasa Interés Anual (%) *</label>
                            <input type="number" step="0.01" name="tasa_interes_anual" placeholder="Ej: 10.00" required>
                        </div>
                        <div>
                            <label>Plazo (meses) *</label>
                            <input type="number" name="plazo_meses" required>
                        </div>
                        <div>
                            <label>Fecha Desembolso *</label>
                            <input type="date" name="fecha_desembolso" required>
                        </div>
                    </div>
                    <button type="submit" name="registrar" class="btn-primary">Registrar Préstamo</button>
                </form>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h2>Lista de Préstamos</h2>
                    <span style="font-size:13px; color:var(--gray-500);">Total: <?= count($prestamos) ?> registros</span>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Monto</th>
                                <th>Interés</th>
                                <th>Plazo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($prestamos) > 0): ?>
                                <?php foreach ($prestamos as $p): ?>
                                <tr>
                                    <td><?= $p['id_prestamo'] ?></td>
                                    <td><?= htmlspecialchars($p['nombre_completo']) ?></td>
                                    <td><?= number_format($p['monto_prestado'], 2) ?> Bs</td>
                                    <td><?= $p['tasa_interes_anual'] ?>%</td>
                                    <td><?= $p['plazo_meses'] ?> meses</td>
                                    <td><span class="status <?= $p['estado'] ?>"><?= strtoupper($p['estado']) ?></span></td>
                                    <td><a href="amortizaciones.php?id=<?= $p['id_prestamo'] ?>" class="btn-view">Ver Cuotas</a></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" style="text-align:center;">No hay préstamos registrados.</td></tr>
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