<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['analyst', 'admin']);
$body = read_json_body();

$booking_id = (int)($body['booking_id'] ?? 0);
$test_id    = (int)($body['test_id']    ?? 0);

if (!$booking_id || !$test_id) {
    json_out(['ok' => false, 'msg' => 'بيانات ناقصة'], 400);
}

$conn = db();

// تحقق صلاحية المحلل
if ($u['role'] === 'analyst') {
    $stmt = $conn->prepare("SELECT analyst_id FROM bookings WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row || (int)$row['analyst_id'] !== (int)$u['analyst_id']) {
        json_out(['ok' => false, 'msg' => 'لا تملك صلاحية'], 403);
    }
}

// تحقق إن التحليل غير مضاف مسبقاً
$stmt = $conn->prepare("SELECT id FROM booking_tests WHERE booking_id = ? AND test_id = ? LIMIT 1");
$stmt->bind_param("ii", $booking_id, $test_id);
$stmt->execute();
if ($stmt->get_result()->fetch_assoc()) {
    json_out(['ok' => true, 'msg' => 'مضاف مسبقاً']); // ليس خطأ
}

// أضف التحليل
$stmt = $conn->prepare("INSERT INTO booking_tests (booking_id, test_id) VALUES (?, ?)");
$stmt->bind_param("ii", $booking_id, $test_id);
if (!$stmt->execute()) {
    json_out(['ok' => false, 'msg' => 'فشل الإضافة: ' . $conn->error], 500);
}

json_out(['ok' => true]);
