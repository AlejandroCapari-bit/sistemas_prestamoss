<?php
// views/login.php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | Sistema de Préstamos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
    <style>
        body {
            background: #eff6ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        .login-container {
            background: #ffffff;
            padding: 44px 40px 36px;
            border-radius: 12px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.08);
            max-width: 420px;
            width: 100%;
            border: 1px solid #e2e8f0;
        }

        /* LOGO BANCARIO CON 🏛️ */
        .logo-bancario {
            text-align: center;
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 2px solid #e2e8f0;
        }

        .logo-bancario .banco-icono {
            font-size: 80px;
            display: block;
            margin-bottom: 4px;
            line-height: 1;
        }

        .logo-bancario .banco-nombre {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: 1px;
        }

        .logo-bancario .banco-nombre span {
            color: #1a56db;
        }

        .logo-bancario .banco-slogan {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #64748b;
            margin-top: 4px;
            font-weight: 400;
        }

        .logo-bancario .banco-linea {
            width: 60px;
            height: 3px;
            background: #1a56db;
            margin: 10px auto 0;
            border-radius: 4px;
        }

        /* Formulario */
        .login-container label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 4px;
        }

        .login-container input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
            background: #f8fafc;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .login-container input:focus {
            outline: none;
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.10);
            background: #ffffff;
        }

        .login-container .btn-login {
            width: 100%;
            padding: 12px;
            background: #1a56db;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 4px;
        }

        .login-container .btn-login:hover {
            background: #1e40af;
        }

        /* Mensajes de alerta */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-weight: 500;
            font-size: 14px;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        .alert-info {
            background: #dbeafe;
            color: #1a56db;
            border-left: 4px solid #1a56db;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- LOGO CON 🏛️ GRANDE ARRIBA -->
        <div class="logo-bancario">
            <span class="banco-icono">🏛️</span>
            <div class="banco-nombre">Préstamos<span>Pro</span></div>
            <div class="banco-slogan">Soluciones Financieras</div>
            <div class="banco-linea"></div>
        </div>

        <!-- Mensajes de error o éxito -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['info'])): ?>
            <div class="alert alert-info"><?= htmlspecialchars($_GET['info']) ?></div>
        <?php endif; ?>

        <!-- Formulario -->
        <form action="../controllers/login_controller.php" method="POST">
            <label for="nombre_usuario">Usuario</label>
            <input type="text" name="nombre_usuario" id="nombre_usuario" placeholder="Ingrese su usuario" required autofocus>

            <label for="contraseña">Contraseña</label>
            <input type="password" name="contraseña" id="contraseña" placeholder="Ingrese su contraseña" required>

            <button type="submit" class="btn-login">Iniciar Sesión</button>
        </form>
    </div>
</body>
</html>