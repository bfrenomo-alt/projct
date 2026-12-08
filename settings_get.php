<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

require_login(['admin', 'analyst']);

$conn = db();

function get_setting(mysqli $conn, string $key, string $default=''){
    $stmt = $conn->prepare("SELECT v FROM settings WHERE k=? LIMIT 1");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row['v'] ?? $default;
}

$settings = [
    'outside_fee' => (int)get_setting($conn, 'outside_fee', '15000'),
    'photo_discount_start' => (int)get_setting($conn, 'photo_discount_start', '1'),
    'photo_discount_max_percent' => (int)get_setting($conn, 'max_discount', '100'),
];

json_out([
    'ok' => true,
    'settings' => $settings
]);