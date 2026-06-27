<?php
// views/garantias.php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_garantia'])) {
    $id_prestamo = (int)$_POST['id_prestamo'];
    $tipo_bien = $_POST['tipo_bien'];
    $descripcion = trim($_POST['descripcion']);
    $valor_avaluo = (float)$_POST['valor_avaluo'];
    $num_serie = trim($_POST['num_serie'] ?? '');
    $estado_fisico = trim($_POST['estado_fisico'] ?? '');

    try {
        $stmt = $pdo->prepare("INSERT INTO garantias (id_prestamo, tipo_bien, descripcion, valor_avaluo, num_serie, estado_fisico) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id_prestamo, $tipo_bien, $descripcion, $valor_avaluo, $num_serie, $estado_fisico]);
        $mensaje = 'Garantía registrada exitosamente.';
    } catch (PDOException $e) {
        $errores[] = 'Error al registrar: ' . $e->getMessage();
    }
}

if (isset($_GET['eliminar'])) {
    $id_garantia = (int)$_GET['eliminar'];
    try {
        $stmt = $pdo->prepare("DELETE FROM garantias WHERE id_garantia = ?");
        $stmt->execute([$id_garantia]);
        $mensaje = 'Garantía eliminada correctamente.';
    } catch (PDOException $e) {
        $errores[] = 'Error al eliminar: ' . $e->getMessage();
    }
}

$prestamos = $pdo->query("SELECT p.id_prestamo, c.nombre_completo, c.apellidos FROM prestamos p JOIN clientes c ON p.id_cliente = c.id_cliente ORDER BY p.id_prestamo DESC")->fetchAll();
$garantias = $pdo->query("SELECT g.*, p.id_prestamo, c.nombre_completo, c.apellidos FROM garantias g JOIN prestamos p ON g.id_prestamo = p.id_prestamo JOIN clientes c ON p.id_cliente = c.id_cliente ORDER BY g.id_garantia DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garantías | Sistema de Préstamos</title>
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
            <a href="garantias.php" class="active">Garantías</a>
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
                <h2>Registrar Garantía</h2>
                <form method="POST">
                    <div class="form-grid">
                        <div>
                            <label>Préstamo *</label>
                            <select name="id_prestamo" required>
                                <option value="">Selecciona...</option>
                                <?php foreach ($prestamos as $p): ?>
                                    <option value="<?= $p['id_prestamo'] ?>">#<?= $p['id_prestamo'] ?> - <?= htmlspecialchars($p['nombre_completo'] . ' ' . $p['apellidos']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label>Tipo de Bien *</label>
                            <select name="tipo_bien" required>
                                <option value="joya">Joya</option>
                                <option value="auto">Auto</option>
                                <option value="laptop">Laptop</option>
                                <option value="celular">Celular</option>
                                <option value="electrodomestico">Electrodoméstico</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div>
                            <label>Descripción *</label>
                            <input type="text" name="descripcion" required>
                        </div>
                        <div>
                            <label>Valor Avaluo (Bs) *</label>
                            <input type="number" step="0.01" name="valor_avaluo" required>
                        </div>
                        <div>
                            <label>Número de Serie</label>
                            <input type="text" name="num_serie">
                        </div>
                        <div>
                            <label>Estado Físico</label>
                            <select name="estado_fisico">
                                <option value="">Selecciona...</option>
                                <option value="excelente">Excelente</option>
                                <option value="bueno">Bueno</option>
                                <option value="regular">Regular</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="registrar_garantia" class="btn-primary">Registrar Garantía</button>
                </form>
            </div>

            <div class="table-container">
                <div class="table-header">
                    <h2>Lista de Garantías</h2>
                    <span style="font-size:13px; color:var(--gray-500);">Total: <?= count($garantias) ?> registros</span>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Préstamo</th>
                                <th>Cliente</th>
                                <th>Tipo</th>
                                <th>Descripción</th>
                                <th>Valor Avaluo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($garantias) > 0): ?>
                                <?php foreach ($garantias as $g): ?>
                                <tr>
                                    <td><?= $g['id_garantia'] ?></td>
                                    <td>#<?= $g['id_prestamo'] ?></td>
                                    <td><?= htmlspecialchars($g['nombre_completo'] . ' ' . $g['apellidos']) ?></td>
                                    <td><?= ucfirst($g['tipo_bien']) ?></td>
                                    <td><?= htmlspecialchars($g['descripcion']) ?></td>
                                    <td><?= number_format($g['valor_avaluo'], 2) ?> Bs</td>
                                    <td><a href="garantias.php?eliminar=<?= $g['id_garantia'] ?>" onclick="return confirm('¿Eliminar esta garantía?')" class="btn-delete">Eliminar</a></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" style="text-align:center;">No hay garantías registradas.</td></tr>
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