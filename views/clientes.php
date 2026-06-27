<?php
// views/clientes.php - Gestión de Clientes (Agregar + Editar + Eliminar)
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

// --- REGISTRAR NUEVO CLIENTE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $tipo_documento = $_POST['tipo_documento'] ?? 'CI';
    $documento = trim($_POST['documento'] ?? '');
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $ingresos_mensuales = $_POST['ingresos_mensuales'] ?? 0;
    $ocupacion = trim($_POST['ocupacion'] ?? '');

    $errores = [];
    if (empty($documento)) $errores[] = 'El documento es obligatorio.';
    if (empty($nombre_completo)) $errores[] = 'El nombre es obligatorio.';
    if (empty($apellidos)) $errores[] = 'Los apellidos son obligatorios.';

    if (empty($errores)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO clientes (tipo_documento, documento, nombre_completo, apellidos, fecha_nacimiento, telefono, email, direccion, ciudad, ingresos_mensuales, ocupacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$tipo_documento, $documento, $nombre_completo, $apellidos, $fecha_nacimiento, $telefono, $email, $direccion, $ciudad, $ingresos_mensuales, $ocupacion]);
            $mensaje = '✅ Cliente registrado exitosamente.';
            header('Location: clientes.php');
            exit();
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $errores[] = '❌ El documento ya está registrado.';
            } else {
                $errores[] = '❌ Error al registrar: ' . $e->getMessage();
            }
        }
    }
}

// --- ACTUALIZAR CLIENTE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $id = (int)$_POST['id_cliente'];
    $tipo_documento = $_POST['tipo_documento'] ?? 'CI';
    $documento = trim($_POST['documento'] ?? '');
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $ingresos_mensuales = $_POST['ingresos_mensuales'] ?? 0;
    $ocupacion = trim($_POST['ocupacion'] ?? '');

    $errores = [];
    if (empty($documento)) $errores[] = 'El documento es obligatorio.';
    if (empty($nombre_completo)) $errores[] = 'El nombre es obligatorio.';
    if (empty($apellidos)) $errores[] = 'Los apellidos son obligatorios.';

    if (empty($errores)) {
        try {
            $stmt = $pdo->prepare("UPDATE clientes SET tipo_documento = ?, documento = ?, nombre_completo = ?, apellidos = ?, fecha_nacimiento = ?, telefono = ?, email = ?, direccion = ?, ciudad = ?, ingresos_mensuales = ?, ocupacion = ? WHERE id_cliente = ?");
            $stmt->execute([$tipo_documento, $documento, $nombre_completo, $apellidos, $fecha_nacimiento, $telefono, $email, $direccion, $ciudad, $ingresos_mensuales, $ocupacion, $id]);
            $mensaje = '✅ Cliente actualizado exitosamente.';
            header('Location: clientes.php');
            exit();
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $errores[] = '❌ El documento ya está registrado en otro cliente.';
            } else {
                $errores[] = '❌ Error al actualizar: ' . $e->getMessage();
            }
        }
    }
}

// --- ELIMINAR CLIENTE (CON VERIFICACIÓN CORREGIDA) ---
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    
    try {
        // 1. Verificar si tiene préstamos activos (no cancelados)
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM prestamos WHERE id_cliente = ? AND estado != 'cancelado'");
        $stmt->execute([$id]);
        $prestamos_activos = $stmt->fetchColumn();
        
        // 2. Verificar si tiene garantías asociadas (usando JOIN)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM garantias g 
            INNER JOIN prestamos p ON g.id_prestamo = p.id_prestamo 
            WHERE p.id_cliente = ?
        ");
        $stmt->execute([$id]);
        $total_garantias = $stmt->fetchColumn();
        
        // 3. Verificar si tiene pagos asociados (a través de amortizaciones)
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM pagos pa 
            INNER JOIN amortizaciones a ON pa.id_amortizacion = a.id_amortizacion
            INNER JOIN prestamos p ON a.id_prestamo = p.id_prestamo 
            WHERE p.id_cliente = ?
        ");
        $stmt->execute([$id]);
        $total_pagos = $stmt->fetchColumn();
        
        $motivos = [];
        if ($prestamos_activos > 0) {
            $motivos[] = "$prestamos_activos préstamo(s) activo(s)";
        }
        if ($total_garantias > 0) {
            $motivos[] = "$total_garantias garantía(s) asociada(s)";
        }
        if ($total_pagos > 0) {
            $motivos[] = "$total_pagos pago(s) registrado(s)";
        }
        
        if (!empty($motivos)) {
            $errores[] = '❌ No se puede eliminar el cliente porque tiene: ' . implode(', ', $motivos) . '.';
        } else {
            $pdo->beginTransaction();
            
            // Eliminar préstamos del cliente (si los tiene pero están cancelados)
            $stmt = $pdo->prepare("DELETE FROM prestamos WHERE id_cliente = ?");
            $stmt->execute([$id]);
            
            // Eliminar el cliente
            $stmt = $pdo->prepare("DELETE FROM clientes WHERE id_cliente = ?");
            $stmt->execute([$id]);
            
            $pdo->commit();
            $mensaje = '✅ Cliente eliminado correctamente.';
            header('Location: clientes.php');
            exit();
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $errores[] = '❌ Error al eliminar: ' . $e->getMessage();
    }
}

// --- OBTENER LISTA DE CLIENTES ---
$clientes = $pdo->query("SELECT * FROM clientes ORDER BY id_cliente DESC")->fetchAll();

// --- OBTENER CLIENTE PARA EDITAR ---
$cliente_editar = null;
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
    $stmt->execute([$id]);
    $cliente_editar = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes | Sistema de Préstamos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
    <style>
        .btn-accion {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            margin: 0 2px;
        }
        .btn-editar {
            background: #dbeafe;
            color: #1a56db;
        }
        .btn-editar:hover {
            background: #1a56db;
            color: white;
        }
        .btn-eliminar-cliente {
            background: #fee2e2;
            color: #dc2626;
        }
        .btn-eliminar-cliente:hover {
            background: #dc2626;
            color: white;
        }
        .texto-ayuda {
            font-size: 11px;
            color: #94a3b8;
            display: block;
            margin-top: 2px;
        }
        .form-editar {
            border-left: 4px solid #1a56db;
        }
    </style>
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
            <a href="clientes.php" class="active">Clientes</a>
            <a href="prestamos.php">Préstamos</a>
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

            <!-- FORMULARIO REGISTRAR / EDITAR CLIENTE -->
            <div class="form-section <?= $cliente_editar ? 'form-editar' : '' ?>">
                <h2><?= $cliente_editar ? '✏️ Editar Cliente' : '📝 Registrar Nuevo Cliente' ?></h2>
                <form method="POST">
                    <?php if ($cliente_editar): ?>
                        <input type="hidden" name="id_cliente" value="<?= $cliente_editar['id_cliente'] ?>">
                    <?php endif; ?>
                    <div class="form-grid">
                        <div>
                            <label>Tipo Documento</label>
                            <select name="tipo_documento">
                                <option value="CI" <?= ($cliente_editar && $cliente_editar['tipo_documento'] == 'CI') ? 'selected' : '' ?>>CI</option>
                                <option value="NIT" <?= ($cliente_editar && $cliente_editar['tipo_documento'] == 'NIT') ? 'selected' : '' ?>>NIT</option>
                                <option value="PASAPORTE" <?= ($cliente_editar && $cliente_editar['tipo_documento'] == 'PASAPORTE') ? 'selected' : '' ?>>Pasaporte</option>
                            </select>
                        </div>
                        <div>
                            <label>Documento *</label>
                            <input type="text" name="documento" value="<?= $cliente_editar ? htmlspecialchars($cliente_editar['documento']) : '' ?>" required>
                        </div>
                        <div>
                            <label>Nombre *</label>
                            <input type="text" name="nombre_completo" value="<?= $cliente_editar ? htmlspecialchars($cliente_editar['nombre_completo']) : '' ?>" required>
                        </div>
                        <div>
                            <label>Apellidos *</label>
                            <input type="text" name="apellidos" value="<?= $cliente_editar ? htmlspecialchars($cliente_editar['apellidos']) : '' ?>" required>
                        </div>
                        <div>
                            <label>Fecha Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" value="<?= $cliente_editar ? $cliente_editar['fecha_nacimiento'] : '' ?>">
                        </div>
                        <div>
                            <label>Teléfono</label>
                            <input type="text" name="telefono" value="<?= $cliente_editar ? htmlspecialchars($cliente_editar['telefono']) : '' ?>">
                        </div>
                        <div>
                            <label>Email</label>
                            <input type="email" name="email" value="<?= $cliente_editar ? htmlspecialchars($cliente_editar['email']) : '' ?>">
                        </div>
                        <div>
                            <label>Dirección</label>
                            <input type="text" name="direccion" value="<?= $cliente_editar ? htmlspecialchars($cliente_editar['direccion']) : '' ?>">
                        </div>
                        <div>
                            <label>Ciudad</label>
                            <input type="text" name="ciudad" value="<?= $cliente_editar ? htmlspecialchars($cliente_editar['ciudad']) : '' ?>">
                        </div>
                        <div>
                            <label>Ingresos Mensuales (Bs)</label>
                            <input type="number" step="0.01" name="ingresos_mensuales" value="<?= $cliente_editar ? $cliente_editar['ingresos_mensuales'] : '' ?>">
                        </div>
                        <div>
                            <label>Ocupación</label>
                            <input type="text" name="ocupacion" value="<?= $cliente_editar ? htmlspecialchars($cliente_editar['ocupacion']) : '' ?>">
                        </div>
                    </div>
                    <?php if ($cliente_editar): ?>
                        <button type="submit" name="actualizar" class="btn-primary" style="background:#1a56db;">Actualizar Cliente</button>
                        <a href="clientes.php" class="btn-accion" style="background:#e2e8f0; color:#475569; padding:8px 20px; display:inline-block; margin-top:8px;">Cancelar</a>
                    <?php else: ?>
                        <button type="submit" name="registrar" class="btn-primary">Guardar Cliente</button>
                    <?php endif; ?>
                </form>
            </div>

            <!-- TABLA DE CLIENTES -->
            <div class="table-container">
                <div class="table-header">
                    <h2>Lista de Clientes</h2>
                    <span style="font-size:13px; color:var(--gray-500);">Total: <?= count($clientes) ?> registros</span>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Documento</th>
                                <th>Nombre</th>
                                <th>Apellidos</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Ingresos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($clientes) > 0): ?>
                                <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?= $cliente['id_cliente'] ?></td>
                                    <td><?= htmlspecialchars($cliente['documento']) ?></td>
                                    <td><?= htmlspecialchars($cliente['nombre_completo']) ?></td>
                                    <td><?= htmlspecialchars($cliente['apellidos']) ?></td>
                                    <td><?= htmlspecialchars($cliente['telefono']) ?></td>
                                    <td><?= htmlspecialchars($cliente['email']) ?></td>
                                    <td><?= number_format($cliente['ingresos_mensuales'], 2) ?> Bs</td>
                                    <td>
                                        <a href="clientes.php?editar=<?= $cliente['id_cliente'] ?>" class="btn-accion btn-editar">Editar</a>
                                        <a href="clientes.php?eliminar=<?= $cliente['id_cliente'] ?>" 
                                           onclick="return confirm('⚠️ ¿Eliminar este cliente? Solo se eliminará si no tiene préstamos activos, garantías o pagos asociados.')" 
                                           class="btn-accion btn-eliminar-cliente">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="8" style="text-align:center;">No hay clientes registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px 20px; margin-top:16px;">
                <p style="font-size:13px; color:#475569; margin:0;">
                    <strong>📌 Nota:</strong> Solo se pueden eliminar clientes que <strong>no tengan</strong> préstamos activos, garantías o pagos asociados.
                </p>
            </div>
        </main>

        <footer class="footer">
            Sistema de Gestión de Préstamos v2.0 | La Paz - Bolivia
        </footer>
    </div>
</body>
</html>