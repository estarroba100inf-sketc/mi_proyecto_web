<?php
// =====================================================
// FUNCIONES DE AUTENTICACIÓN Y SEGURIDAD
// =====================================================
// TODO: Revisar la optimización de este archivo php
require_once __DIR__ . '/config.php';

function iniciarSesionSegura(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 3600,
            'path'     => '/',
            'secure'   => false, // true en producción con HTTPS
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
}

function estaAutenticado(): bool {
    iniciarSesionSegura();
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_usuario']);
}

function requerirAutenticacion(): void {
    if (!estaAutenticado()) {
        header('Location: login.php');
        exit;
    }
    // Regenerar ID de sesión periódicamente
    if (!isset($_SESSION['ultimo_regenerado']) || time() - $_SESSION['ultimo_regenerado'] > 300) {
        session_regenerate_id(true);
        $_SESSION['ultimo_regenerado'] = time();
    }
}

function login(string $usuario, string $password): bool {
    $db = getDB();
    $stmt = $db->prepare("SELECT id, nombre, usuario, password_hash, rol FROM administradores WHERE usuario = ? AND activo = 1");
    $stmt->execute([$usuario]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        iniciarSesionSegura();
        session_regenerate_id(true);
        $_SESSION['admin_id']       = $admin['id'];
        $_SESSION['admin_nombre']   = $admin['nombre'];
        $_SESSION['admin_usuario']  = $admin['usuario'];
        $_SESSION['admin_rol']      = $admin['rol'];
        $_SESSION['ultimo_regenerado'] = time();

        // Registrar último acceso
        $db->prepare("UPDATE administradores SET ultimo_acceso = NOW() WHERE id = ?")->execute([$admin['id']]);
        return true;
    }
    return false;
}

function logout(): void {
    iniciarSesionSegura();
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function esSuperAdmin(): bool {
    return isset($_SESSION['admin_rol']) && $_SESSION['admin_rol'] === 'superadmin';
}

function generarCSRFToken(): string {
    iniciarSesionSegura();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validarCSRFToken(string $token): bool {
    iniciarSesionSegura();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
