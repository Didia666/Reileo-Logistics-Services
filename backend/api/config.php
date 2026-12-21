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

define('DB_PREFIX', getenv('DB_PREFIX') ?: '');

function getDB() {
    try {
        $databaseUrl = getenv('DATABASE_URL');

        if (!$databaseUrl) {
            throw new RuntimeException('DATABASE_URL environment variable is missing.');
        }

        $parts = parse_url($databaseUrl);

        if (
            $parts === false ||
            empty($parts['host']) ||
            empty($parts['user']) ||
            !isset($parts['pass']) ||
            empty($parts['path'])
        ) {
            throw new RuntimeException('Invalid DATABASE_URL.');
        }

        $host = $parts['host'];
        $port = $parts['port'] ?? 3306;
        $database = rawurldecode(ltrim($parts['path'], '/'));
        $username = rawurldecode($parts['user']);
        $password = rawurldecode($parts['pass']);

        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

        $conn = new PDO($dsn, $username, $password);

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $conn;

    } catch (Throwable $e) {
        http_response_code(500);

        error_log('Database connection failed: ' . $e->getMessage());

        echo json_encode([
            'error' => 'Database connection failed.'
        ]);

        exit;
    }
}

function tableName($name) {
    return DB_PREFIX . $name;
}
