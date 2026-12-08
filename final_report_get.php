<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

// التأكد من تسجيل الدخول
$u = require_login(['analyst', 'admin']);
$conn = db();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    echo json_encode(["ok" => false, "msg" => "رقم الحجز مفقود"]);
    exit;
}

// 1. جلب بيانات الحجز والمريض
$stmt = $conn->prepare("SELECT b.*, a.name as analyst_name 
                        FROM bookings b 
                        LEFT JOIN analysts a ON b.analyst_id = a.id 
                        WHERE b.booking_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    echo json_encode(["ok" => false, "msg" => "الحجز غير موجود"]);
    exit;
}

// 2. جلب النتائج النهائية من جدول results_final
$stmtRes = $conn->prepare("SELECT results_json FROM results_final WHERE booking_id = ?");
$stmtRes->bind_param("i", $id);
$stmtRes->execute();
$resRow = $stmtRes->get_result()->fetch_assoc();
$resultsMap = $resRow ? json_decode($resRow['results_json'], true) : [];

// 3. تحويل نص التحاليل المطلوبة إلى مصفوفة (إذا كانت مخزنة كنص)
// ملاحظة: هذا يعتمد على هيكلية جدولك، هنا نفترض وجود قائمة تحاليل مرتبطة
$tests = []; 
// يمكنك هنا إجراء Query إضافي لجلب أسماء التحاليل وأسعارها المرتبطة بـ booking_id

echo json_encode([
    "ok" => true,
    "report" => [
        "booking" => $booking,
        "results" => $resultsMap
    ]
]);