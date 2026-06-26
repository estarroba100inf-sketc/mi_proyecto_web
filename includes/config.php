<?php
// =====================================================
// CONFIGURACIÓN DE BASE DE DATOS - U.E. INGAVI
// Ajusta estos valores según tu entorno XAMPP
// =====================================================
// TODO: Revisar la optimización de este archivo php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ue_ingavi');
define('DB_USER', 'root');      // Usuario XAMPP por defecto
define('DB_PASS', '');           // Contraseña XAMPP (vacía por defecto)
define('DB_CHARSET', 'utf8mb4');

define('BASE_URL', 'http://localhost/ue-ingavi/');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/pdfs/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 MB

// Conexión PDO (singleton)
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:2rem;background:#ffebee;color:#c62828;border-radius:8px;margin:2rem;">
                <h2>❌ Error de conexión a la base de datos</h2>
                <p>Verifica que XAMPP esté corriendo y que la base de datos <strong>ue_ingavi</strong> exista.</p>
                <p><small>' . htmlspecialchars($e->getMessage()) . '</small></p>
            </div>');
        }
    }
    return $pdo;
}
