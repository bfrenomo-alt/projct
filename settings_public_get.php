<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

$conn = db();

function get_s(mysqli $conn, string $key, string $default = ''): string {
    $stmt = $conn->prepare("SELECT v FROM settings WHERE k=? LIMIT 1");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row['v'] ?? $default;
}

json_out([
    'ok' => true,
    'settings' => [
        'outside_fee'               => (int)get_s($conn, 'outside_fee',         '15000'),
        'photo_discount_start'      => (int)get_s($conn, 'photo_discount_start', '2'),
        'photo_discount_max_percent'=> (int)get_s($conn, 'max_discount',         '100'),
    ]
]);
