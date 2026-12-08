<?php
// api/booking_update_discount.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['analyst', 'admin']);
$input = json_decode(file_get_contents('php://input'), true);
$booking_id = (int)($input['booking_id'] ?? 0);
$selected_count = (int)($input['selected_count'] ?? 0);
$discount_percent = (int)($input['discount_percent'] ?? 0);
$new_total = (float)($input['total'] ?? 0);

if (!$booking_id) {
    echo json_encode(['ok' => false, 'msg' => 'ID مفقود']);
    exit;
}

$conn = db();

// التحقق من صلاحية المحلل (إن كان analyst)
if ($u['role'] === 'analyst') {
    $stmt = $conn->prepare("SELECT analyst_id, draw_place FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    // السماح إذا كان المحلل هو صاحب الحجز، أو كان الحجز خارجي (outside)
    if (!$row || ((int)$row['analyst_id'] !== (int)$u['analyst_id'] && $row['draw_place'] !== 'outside')) {
        echo json_encode(['ok' => false, 'msg' => 'لا تملك صلاحية تعديل هذا الحجز']);
        exit;
    }
}

// تحديث الحجز
$stmt = $conn->prepare("UPDATE bookings SET discount_percent = ?, total = ? WHERE id = ?");
$stmt->bind_param("idi", $discount_percent, $new_total, $booking_id);
if ($stmt->execute()) {
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'msg' => 'فشل تحديث البيانات']);
}