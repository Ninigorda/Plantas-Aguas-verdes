<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'vivero_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuración de reservas
define('DEPOSIT_THRESHOLD', 10000);  // Monto mínimo para requerir seña
define('DEPOSIT_PERCENTAGE', 0.30);  // 30% de seña
define('RESERVATION_DAYS', 4);       // Días para retirar

// Configuración de pagos
define('WHATSAPP_NUMBER', '5491170603043');
define('MERCADOPAGO_LINK', 'https://link.mercadopago.com.ar/prueba1293'); // Cambiar por tu link de MP
define('VIVERO_ADDRESS', 'Crisólogo Larralde 4300, CABA');
define('VIVERO_HOURS', 'Lun-Vie 9:00-18:00 / Sáb 9:00-13:00');

error_reporting(E_ALL);
ini_set('display_errors', 0);

date_default_timezone_set('America/Argentina/Buenos_Aires');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    );
} catch (PDOException $e) {
    error_log("Error de conexión a BD: " . $e->getMessage());
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión a la base de datos',
        'error' => $e->getMessage()
    ]);
    exit();
}

function jsonResponse($success, $message, $data = []) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $data), JSON_UNESCAPED_UNICODE);
    exit;
}

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function sanitizeString($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireAuth() {
    if (!isLoggedIn()) {
        jsonResponse(false, 'No autorizado. Inicia sesión primero.');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        jsonResponse(false, 'Acceso denegado. Se requieren permisos de administrador.');
    }
}
?>