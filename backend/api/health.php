<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

try {

    $pdo = getConnection();
    $pdo->query('SELECT 1');

    http_response_code(200);

    echo json_encode([
        "status" => "healthy",
        "service" => "backend-api",
        "database" => "connected",
        "timestamp" => date("c")
    ]);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "unhealthy",
        "service" => "backend-api",
        "database" => "disconnected",
        "timestamp" => date("c")
    ]);

    // Simpan detail error ke log server jika diperlukan
    error_log($e->getMessage());
}