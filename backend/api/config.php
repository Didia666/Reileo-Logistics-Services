<?php

// ==========================================
// CORS CONFIGURATION
// ==========================================

$allowedOrigins = [
    'https://reileo-logistics-services-production.up.railway.app',
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
}

header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");

header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

header("Access-Control-Allow-Credentials: true");

header("Vary: Origin");

// Handle browser preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}


// ==========================================
// DATABASE CONFIGURATION
// ==========================================

define('DB_HOST', getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: '3306');
define('DB_DATABASE', getenv('DB_DATABASE') ?: getenv('MYSQLDATABASE') ?: 'reileo_logistics_services');
define('DB_USERNAME', getenv('DB_USERNAME') ?: getenv('MYSQLUSER') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: getenv('MYSQLPASSWORD') ?: '');
define('DB_PREFIX', getenv('DB_PREFIX') ?: '');

function getDB() {
    $conn = null;

    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_DATABASE . ";charset=utf8mb4";

        $conn = new PDO($dsn, DB_USERNAME, DB_PASSWORD);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    } catch(PDOException $e) {
        http_response_code(500);

        $isDev = (DB_HOST === 'localhost');

        echo json_encode([
            'error' => $isDev
                ? 'Database connection failed: ' . $e->getMessage()
                : 'Database connection failed.'
        ]);

        exit;
    }

    return $conn;
}

function tableName($name) {
    return DB_PREFIX . $name;
}
