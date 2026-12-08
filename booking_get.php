<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php'; // استخدم db.php بدلاً من auth.php

$booking_id = (int)($_GET['id'] ?? 0);
if ($booking_id <= 0) {
    echo json_encode(["ok" => false, "msg" => "ID مفقود"]);
    exit;
}

$conn = db();

// جلب بيانات الحجز مع اسم المحلل
$stmt = $conn->prepare("
    SELECT b.*, a.name AS analyst_name
    FROM bookings b
    LEFT JOIN analysts a ON a.id = b.analyst_id
    WHERE b.id = ?
    LIMIT 1
");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    echo json_encode(["ok" => false, "msg" => "الحجز غير موجود"]);
    exit;
}

// جلب التحاليل المرتبطة بالحجز
$stmt = $conn->prepare("
    SELECT t.id, t.name, t.description, t.price
    FROM booking_tests bt
    JOIN tests t ON t.id = bt.test_id
    WHERE bt.booking_id = ?
    ORDER BY t.id ASC
");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$tests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    "ok" => true,
    "booking" => $booking,
    "tests" => $tests
]);