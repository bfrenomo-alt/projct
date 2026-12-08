<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

date_default_timezone_set('Asia/Baghdad');

$analyst_id = (int)($_GET['analyst_id'] ?? 0);
$date       = trim($_GET['date'] ?? ''); // يصل كـ YYYY-MM-DD

if (!$analyst_id || !$date) {
    echo json_encode(['ok' => false, 'msg' => 'بيانات ناقصة']);
    exit;
}

$conn = db();

// migration تلقائي: أضف الأعمدة إن لم تكن موجودة
try {
    $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS visit_month TINYINT UNSIGNED NULL");
    $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS visit_year  SMALLINT UNSIGNED NULL");
} catch(Throwable $e) {}

// استخراج رقم اليوم والشهر والسنة من التاريخ المُرسل
$ts          = strtotime($date);
$visit_day   = (int)date('j', $ts);
$visit_month = (int)date('n', $ts);
$visit_year  = (int)date('Y', $ts);

// تحقق إن أعمدة visit_month و visit_year موجودة
$colCheck = $conn->query("SHOW COLUMNS FROM bookings LIKE 'visit_month'");
$hasMonthYear = ($colCheck && $colCheck->num_rows > 0);

if ($hasMonthYear) {
    $stmt = $conn->prepare("
        SELECT visit_time
        FROM bookings
        WHERE analyst_id  = ?
          AND visit_day   = ?
          AND visit_month = ?
          AND visit_year  = ?
          AND status     != 'cancelled'
    ");
    $stmt->bind_param("iiii", $analyst_id, $visit_day, $visit_month, $visit_year);
} else {
    // fallback: نقارن بـ visit_day فقط (يمنع نفس الوقت في أي يوم بنفس الرقم)
    $stmt = $conn->prepare("
        SELECT visit_time
        FROM bookings
        WHERE analyst_id = ?
          AND visit_day  = ?
          AND status    != 'cancelled'
    ");
    $stmt->bind_param("ii", $analyst_id, $visit_day);
}

$stmt->execute();
$res    = $stmt->get_result();
$booked = [];
while ($row = $res->fetch_assoc()) {
    $booked[] = $row['visit_time'];
}

echo json_encode([
    'ok'     => true,
    'booked' => $booked
]);
