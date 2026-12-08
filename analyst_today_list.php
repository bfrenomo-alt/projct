<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

date_default_timezone_set('Asia/Baghdad');

$u = require_login(['analyst']);
$conn = db();
$conn->query("SET time_zone = '+03:00'");

$analyst_id = (int)($u['analyst_id'] ?? 0);
if (!$analyst_id) json_out(["ok" => false, "msg" => "محلل خطأ"], 400);

$today = date('Y-m-d');

try {
    // جلب الحجوزات مع حالة الحضور من جدول attendance_tracking
    $sql = "SELECT 
                b.id AS booking_id,
                b.analyst_id,
                b.full_name,
                b.phone,
                b.gender,
                b.birth_date,
                b.visit_day,
                b.visit_time,
                b.draw_place,
                b.total,
                b.status,
                b.uf_code,
                b.barcode_text,
                b.created_at,
                COALESCE(at.status, 'booked') AS attendance_status
            FROM bookings b
            LEFT JOIN attendance_tracking at ON at.booking_id = b.id
            WHERE b.analyst_id = ? AND DATE(b.created_at) = ?
            ORDER BY b.id DESC LIMIT 300";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $analyst_id, $today);
    $stmt->execute();

    $rows = [];
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $rows[] = $r;
    }

    json_out(["ok" => true, "today" => $today, "rows" => $rows]);
} catch (Throwable $e) {
    json_out(["ok" => false, "msg" => "خطأ DB"], 500);
}