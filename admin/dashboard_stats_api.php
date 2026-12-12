<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isUserLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$response = [
    'total' => 0,
    'confirmed' => 0,
    'pending' => 0,
    'rejected' => 0,
    'max_capacity' => 100,
    'remaining_places' => 100
];

try {
    $stmtCap = $pdo->query("SELECT max_capacity FROM conference_info ORDER BY id ASC LIMIT 1");
    $cap = (int) $stmtCap->fetchColumn();
    if ($cap > 0) {
        $response['max_capacity'] = $cap;
    }

    $stmtCounts = $pdo->query("
        SELECT
            COUNT(*) AS total_count,
            SUM(CASE WHEN LOWER(status) = 'confirmed' THEN 1 ELSE 0 END) AS confirmed_count,
            SUM(CASE WHEN LOWER(status) = 'pending' THEN 1 ELSE 0 END) AS pending_count,
            SUM(CASE WHEN LOWER(status) = 'rejected' THEN 1 ELSE 0 END) AS rejected_count
        FROM registrations
    ");
    $row = $stmtCounts->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $response['total'] = (int) ($row['total_count'] ?? 0);
        $response['confirmed'] = (int) ($row['confirmed_count'] ?? 0);
        $response['pending'] = (int) ($row['pending_count'] ?? 0);
        $response['rejected'] = (int) ($row['rejected_count'] ?? 0);
    }

    if (function_exists('getRemainingPlaces')) {
        $response['remaining_places'] = getRemainingPlaces($pdo);
    } else {
        $response['remaining_places'] = max(0, $response['max_capacity'] - $response['confirmed']);
    }
} catch (Throwable $e) {
    error_log('Stats API error: ' . $e->getMessage());
}

echo json_encode($response);
