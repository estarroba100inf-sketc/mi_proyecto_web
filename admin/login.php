<?php
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

iniciarSesionSegura();

// Si ya está autenticado, redirigir al dashboard
if (estaAutenticado()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario']  ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($usuario) || empty($password)) {
        $error = 'Complete todos los campos.';
    } elseif (!login($usuario, $password)) {
        $error = 'Usuario o contraseña incorrectos.';
        // Pequeño delay para mitigar fuerza bruta
        sleep(1);
    } else {
        header('Location: dashboard.php');
        exit;
    }
}
?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo — U.E. Ingavi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js" defer></script>
</head>
<body>
<div class="login-page">
    <div class="login-card animate-up">
        <div class="login-logo">I</div>
        <h1 class="login-title">Panel Administrativo</h1>
        <p class="login-sub">U.E. Ingavi — Acceso restringido</p>

        <?php if ($error): ?>
        <div class="alert alert-error">
            <i data-feather="alert-circle" style="width:18px;height:18px;"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label">Usuario</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--gray-400);">
                        <i data-feather="user" style="width:16px;height:16px;"></i>
                    </span>
                    <input type="text" name="usuario" class="form-control" style="padding-left:2.5rem;"
                           placeholder="Ingrese su usuario" value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>" autocomplete="username" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Contraseña</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--gray-400);">
                        <i data-feather="lock" style="width:16px;height:16px;"></i>
                    </span>
                    <input type="password" name="password" id="passInput" class="form-control" style="padding-left:2.5rem;padding-right:3rem;"
                           placeholder="Ingrese su contraseña" autocomplete="current-password" required>
                    <button type="button" id="togglePass" style="position:absolute;right:.85rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray-400);cursor:pointer;padding:0;">
                        <i data-feather="eye" style="width:16px;height:16px;"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100" style="justify-content:center;margin-top:.5rem;">
                <i data-feather="log-in"></i> Ingresar
            </button>
        </form>

        <div style="text-align:center;margin-top:1.5rem;">
            <a href="../index.php" style="font-size:.82rem;color:var(--gray-500);">
                <i data-feather="arrow-left" style="width:13px;height:13px;vertical-align:middle;"></i> Volver al sitio
            </a>
        </div>

        <div style="margin-top:1.25rem;padding:.85rem;background:var(--green-pale);border-radius:var(--radius-sm);font-size:.78rem;color:var(--gray-600);text-align:center;">
            <strong>Demo:</strong> usuario <code>admin</code> / contraseña <code>password</code>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    feather.replace();
    document.getElementById('togglePass')?.addEventListener('click', function() {
        const inp = document.getElementById('passInput');
        inp.type = inp.type === 'password' ? 'text' : 'password';
        this.querySelector('svg')?.remove();
        const icon = document.createElement('i');
        icon.setAttribute('data-feather', inp.type === 'password' ? 'eye' : 'eye-off');
        icon.style.width = '16px'; icon.style.height = '16px';
        this.appendChild(icon);
        feather.replace();
    });
});
</script>
</body>
</html>
