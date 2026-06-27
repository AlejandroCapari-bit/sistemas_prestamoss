<?php
// views/pagos.php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_pago'])) {
    $id_amortizacion = (int)$_POST['id_amortizacion'];
    $monto_pagado = (float)$_POST['monto_pagado'];
    $fecha_pago = $_POST['fecha_pago'];
    $metodo_pago = $_POST['metodo_pago'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM amortizaciones WHERE id_amortizacion = ? AND estado = 'pendiente'");
        $stmt->execute([$id_amortizacion]);
        $amortizacion = $stmt->fetch();

        if (!$amortizacion) {
            throw new Exception("Esta cuota ya fue pagada o no existe.");
        }

        $stmt = $pdo->prepare("INSERT INTO pagos (id_amortizacion, monto_pagado, fecha_pago, metodo_pago) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_amortizacion, $monto_pagado, $fecha_pago, $metodo_pago]);

        $stmt = $pdo->prepare("UPDATE amortizaciones SET estado = 'pagado' WHERE id_amortizacion = ?");
        $stmt->execute([$id_amortizacion]);

        $stmt = $pdo->prepare("SELECT id_prestamo FROM amortizaciones WHERE id_amortizacion = ?");
        $stmt->execute([$id_amortizacion]);
        $id_prestamo = $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT SUM(interes_a_pagar) FROM amortizaciones WHERE id_prestamo = ? AND estado = 'pagado'");
        $stmt->execute([$id_prestamo]);
        $total_interes = $stmt->fetchColumn() ?? 0;

        $stmt = $pdo->prepare("SELECT SUM(capital_a_pagar) FROM amortizaciones WHERE id_prestamo = ? AND estado = 'pagado'");
        $stmt->execute([$id_prestamo]);
        $total_capital = $stmt->fetchColumn() ?? 0;

        $stmt = $pdo->prepare("UPDATE prestamos SET total_interes_pagado = ?, capital_pagado = ? WHERE id_prestamo = ?");
        $stmt->execute([$total_interes, $total_capital, $id_prestamo]);

        $stmt = $pdo->prepare("SELECT monto_prestado, capital_pagado FROM prestamos WHERE id_prestamo = ?");
        $stmt->execute([$id_prestamo]);
        $prestamo = $stmt->fetch();
        if ($prestamo['capital_pagado'] >= $prestamo['monto_prestado']) {
            $stmt = $pdo->prepare("UPDATE prestamos SET estado = 'cancelado' WHERE id_prestamo = ?");
            $stmt->execute([$id_prestamo]);
        }

        $mensaje = 'Pago registrado exitosamente.';
    } catch (Exception $e) {
        $errores[] = $e->getMessage();
    } catch (PDOException $e) {
        $errores[] = 'Error al registrar: ' . $e->getMessage();
    }
}

$prestamos_activos = $pdo->query("SELECT p.*, c.nombre_completo FROM prestamos p JOIN clientes c ON p.id_cliente = c.id_cliente WHERE p.estado IN ('activo', 'aprobado') ORDER BY p.id_prestamo DESC")->fetchAll();

$id_prestamo_seleccionado = (int)($_GET['prestamo_id'] ?? 0);
$amortizaciones_pendientes = [];
if ($id_prestamo_seleccionado > 0) {
    $stmt = $pdo->prepare("SELECT a.*, p.monto_prestado, c.nombre_completo FROM amortizaciones a JOIN prestamos p ON a.id_prestamo = p.id_prestamo JOIN clientes c ON p.id_cliente = c.id_cliente WHERE a.id_prestamo = ? AND a.estado = 'pendiente' ORDER BY a.numero_periodo");
    $stmt->execute([$id_prestamo_seleccionado]);
    $amortizaciones_pendientes = $stmt->fetchAll();
}

$historial_pagos = $pdo->query("SELECT pa.*, a.numero_periodo, p.id_prestamo, c.nombre_completo FROM pagos pa JOIN amortizaciones a ON pa.id_amortizacion = a.id_amortizacion JOIN prestamos p ON a.id_prestamo = p.id_prestamo JOIN clientes c ON p.id_cliente = c.id_cliente ORDER BY pa.fecha_pago DESC LIMIT 20")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagos | Sistema de Préstamos</title>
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
            <a href="pagos.php" class="active">Pagos</a>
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
                <h2>Seleccionar Préstamo para Pagar</h2>
                <form method="GET" action="pagos.php">
                    <div class="form-grid">
                        <div>
                            <label>Préstamo Activo</label>
                            <select name="prestamo_id" onchange="this.form.submit()">
                                <option value="">Selecciona un préstamo...</option>
                                <?php foreach ($prestamos_activos as $p): ?>
                                    <option value="<?= $p['id_prestamo'] ?>" <?= $id_prestamo_seleccionado == $p['id_prestamo'] ? 'selected' : '' ?>>
                                        #<?= $p['id_prestamo'] ?> - <?= htmlspecialchars($p['nombre_completo']) ?> (<?= number_format($p['monto_prestado'], 2) ?> Bs)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <?php if ($id_prestamo_seleccionado > 0 && count($amortizaciones_pendientes) > 0): ?>
                <div class="table-container">
                    <div class="table-header">
                        <h2>Cuotas Pendientes del Préstamo #<?= $id_prestamo_seleccionado ?></h2>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>N° Cuota</th>
                                    <th>Interés a Pagar</th>
                                    <th>Capital a Pagar</th>
                                    <th>Saldo Capital</th>
                                    <th>Fecha Vencimiento</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($amortizaciones_pendientes as $a): ?>
                                <tr>
                                    <td><?= $a['numero_periodo'] ?></td>
                                    <td><?= number_format($a['interes_a_pagar'], 2) ?> Bs</td>
                                    <td><?= number_format($a['capital_a_pagar'], 2) ?> Bs</td>
                                    <td><?= number_format($a['saldo_capital'], 2) ?> Bs</td>
                                    <td><?= date('d/m/Y', strtotime($a['fecha_fin'])) ?></td>
                                    <td><button onclick="abrirModalPago(<?= $a['id_amortizacion'] ?>, <?= $a['interes_a_pagar'] + $a['capital_a_pagar'] ?>)" class="btn-primary" style="padding:4px 14px; font-size:13px;">Pagar</button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php elseif ($id_prestamo_seleccionado > 0): ?>
                <div class="alert alert-info">Este préstamo no tiene cuotas pendientes o ya está cancelado.</div>
            <?php endif; ?>

            <div class="table-container">
                <div class="table-header">
                    <h2>Historial de Pagos Recientes</h2>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Préstamo</th>
                                <th>Cliente</th>
                                <th>Cuota</th>
                                <th>Monto</th>
                                <th>Fecha</th>
                                <th>Método</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($historial_pagos) > 0): ?>
                                <?php foreach ($historial_pagos as $pago): ?>
                                <tr>
                                    <td>#<?= $pago['id_prestamo'] ?></td>
                                    <td><?= htmlspecialchars($pago['nombre_completo']) ?></td>
                                    <td>Cuota <?= $pago['numero_periodo'] ?></td>
                                    <td><?= number_format($pago['monto_pagado'], 2) ?> Bs</td>
                                    <td><?= date('d/m/Y', strtotime($pago['fecha_pago'])) ?></td>
                                    <td><?= ucfirst($pago['metodo_pago']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center;">No hay pagos registrados.</td></tr>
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

    <!-- Modal -->
    <div id="modalPago" class="modal-overlay">
        <div class="modal">
            <h2>Registrar Pago</h2>
            <form method="POST">
                <input type="hidden" name="id_amortizacion" id="id_amortizacion">
                <div style="margin-bottom:16px;">
                    <label>Monto a Pagar (Bs)</label>
                    <input type="number" step="0.01" name="monto_pagado" id="monto_pagado" required style="width:100%; padding:9px 12px; border:1px solid #dee2e6; border-radius:4px;">
                </div>
                <div style="margin-bottom:16px;">
                    <label>Fecha de Pago</label>
                    <input type="date" name="fecha_pago" value="<?= date('Y-m-d') ?>" required style="width:100%; padding:9px 12px; border:1px solid #dee2e6; border-radius:4px;">
                </div>
                <div style="margin-bottom:16px;">
                    <label>Método de Pago</label>
                    <select name="metodo_pago" style="width:100%; padding:9px 12px; border:1px solid #dee2e6; border-radius:4px;">
                        <option value="efectivo">Efectivo</option>
                        <option value="transferencia">Transferencia</option>
                        <option value="banco">Banco</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="submit" name="registrar_pago" class="btn-primary">Registrar Pago</button>
                    <button type="button" onclick="cerrarModalPago()" class="btn-delete">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModalPago(id_amortizacion, monto) {
            document.getElementById('id_amortizacion').value = id_amortizacion;
            document.getElementById('monto_pagado').value = monto;
            document.getElementById('modalPago').classList.add('active');
        }

        function cerrarModalPago() {
            document.getElementById('modalPago').classList.remove('active');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalPago');
            if (event.target === modal) {
                modal.classList.remove('active');
            }
        }
    </script>
</body>
</html>