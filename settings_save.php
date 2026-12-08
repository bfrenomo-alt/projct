<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

require_login(['admin']);
$body = read_json_body();
$conn = db();

// قراءة القيم الثلاث من الطلب
$outside_fee          = max(0, (int)($body['outside_fee'] ?? 0));
$photo_discount_start = max(1, (int)($body['photo_discount_start'] ?? 1));
$max_discount         = min(100, max(0, (int)($body['photo_discount_max_percent'] ?? 100)));

function upsert_setting(mysqli $conn, string $key, string $val): void {
    $stmt = $conn->prepare("INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v=?");
    $stmt->bind_param('sss', $key, $val, $val);
    $stmt->execute();
}

try {
    upsert_setting($conn, 'outside_fee',         (string)$outside_fee);
    upsert_setting($conn, 'photo_discount_start', (string)$photo_discount_start);
    upsert_setting($conn, 'max_discount',         (string)$max_discount);

    json_out(['ok' => true, 'msg' => 'تم حفظ الإعدادات بنجاح']);
} catch (Throwable $e) {
    json_out(['ok' => false, 'msg' => 'خطأ DB: ' . $e->getMessage()], 500);
}