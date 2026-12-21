<?php

require_once 'config.php';

header('Content-Type: application/json');

try {
    $conn = getDB();

    $result = $conn->query("SELECT DATABASE() AS database_name");
    $data = $result->fetch();

    echo json_encode([
        'success' => true,
        'message' => 'Database connection successful!',
        'database' => $data['database_name']
    ]);

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed.'
    ]);
}