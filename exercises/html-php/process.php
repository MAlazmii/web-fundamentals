<?php

// Show how PHP receives these examples' fields without storing or forwarding them.
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

if ($method === 'POST') {
    $fields = array_intersect_key($_POST, array_flip(['id', 'role']));
} elseif ($method === 'GET') {
    $fields = array_intersect_key($_GET, array_flip(['fruit', 'contact', 'browser']));
} else {
    header('Allow: GET, POST');
    http_response_code(405);
    echo "{\"error\":\"Use GET or POST\"}\n";
    exit;
}

echo json_encode(['method' => $method, 'fields' => (object) $fields], JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
