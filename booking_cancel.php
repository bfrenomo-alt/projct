<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['admin', 'analyst']);
$conn = db();

$in = json_decode(file_get_contents("php://input"), true);
$booking_id = (int)($in['booking_id'] ?? 0);

if (!$booking_id) {
    echo json_encode(["ok" => false, "msg" => "رقم الحجز غير صحيح"]);
    exit;
}

// 1. معالجة تحديث الحضور إذا تم إرسال attendance_status
$attendance_status = $in['attendance_status'] ?? null;
if ($attendance_status !== null && in_array($attendance_status, ['attended', 'no_show'])) {
    // الحصول على تاريخ الزيارة المتوقع من جدول bookings
    $stmt = $conn->prepare("SELECT visit_date FROM bookings WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $expected_date = $row['visit_date'] ?? date('Y-m-d');
    $actual_date = ($attendance_status === 'attended') ? date('Y-m-d') : null;
    $marked_at = date('Y-m-d H:i:s');

    // إدراج أو تحديث سجل الحضور
    $stmt = $conn->prepare("
        INSERT INTO attendance_tracking (booking_id, expected_date, actual_date, status, marked_at, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, NOW(), NOW())
        ON DUPLICATE KEY UPDATE
            actual_date = VALUES(actual_date),
            status = VALUES(status),
            marked_at = VALUES(marked_at),
            updated_at = NOW()
    ");
    $stmt->bind_param("issss", $booking_id, $expected_date, $actual_date, $attendance_status, $marked_at);
    if ($stmt->execute()) {
        echo json_encode(["ok" => true, "msg" => "تم تحديث الحضور بنجاح"]);
    } else {
        echo json_encode(["ok" => false, "msg" => "فشل تحديث الحضور"]);
    }
    exit;
}

// 2. باقي الكود الأصلي للإلغاء (إذا لم يكن attendance_status)
if ($u['role'] === 'admin') {
    echo json_encode([
        "ok" => false,
        "msg" => "عذراً، لا تملك صلاحية الإلغاء. الإلغاء مسموح للمحللين فقط مع ذكر السبب."
    ]);
    exit;
}

$reason = trim((string)($in['reason'] ?? ""));
if (empty($reason)) {
    echo json_encode(["ok" => false, "msg" => "يرجى كتابة سبب الإلغاء"]);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled', cancel_reason = ? WHERE id = ?");
    $stmt->bind_param("si", $reason, $booking_id);
    if ($stmt->execute()) {
        echo json_encode(["ok" => true, "msg" => "تم إلغاء الحجز بنجاح"]);
    } else {
        echo json_encode(["ok" => false, "msg" => "فشل في تحديث البيانات"]);
    }
} catch (Exception $e) {
    echo json_encode(["ok" => false, "msg" => "خطأ في السيرفر"]);
}