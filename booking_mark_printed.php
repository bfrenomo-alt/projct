<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['analyst','admin']);
$body = read_json_body();
$booking_id = (int)($body['booking_id'] ?? ($_GET['booking_id'] ?? 0));
if($booking_id<=0) json_out(['ok'=>false,'msg'=>'ID مفقود'],400);

$conn = db();

// إنشاء جدول الطباعة لو ما موجود
try{
  $conn->query("CREATE TABLE IF NOT EXISTS barcode_print_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    analyst_id INT UNSIGNED NULL,
    printed_by_role VARCHAR(20) NOT NULL DEFAULT 'analyst',
    printed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_booking (booking_id),
    KEY idx_analyst_date (analyst_id, printed_at)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}catch(Throwable $e){}

// جلب analyst_id من الحجز
$analyst_id = null;
try{
  $stmt = $conn->prepare('SELECT analyst_id FROM bookings WHERE id=? LIMIT 1');
  $stmt->bind_param('i',$booking_id);
  $stmt->execute();
  $r = $stmt->get_result()->fetch_assoc();
  if($r) $analyst_id = (int)$r['analyst_id'];
}catch(Throwable $e){}

$role = (string)($u['role'] ?? 'analyst');

try{
  // 1. تسجيل الطباعة في log
  $stmt = $conn->prepare('INSERT INTO barcode_print_logs (booking_id, analyst_id, printed_by_role, printed_at) VALUES (?,?,?,NOW())');
  $stmt->bind_param('iis',$booking_id,$analyst_id,$role);
  $stmt->execute();

  // 2. تحديث حالة الحجز إلى printed
  try{
    $stmt = $conn->prepare("UPDATE bookings SET status='printed', printed_at=NOW() WHERE id=?");
    $stmt->bind_param('i',$booking_id);
    $stmt->execute();
  }catch(Throwable $e){}

  // 3. حساب تكاليف المواد للتحاليل المرتبطة بالحجز وتخزينها
  try{
    // نجرب جدول test_costs أولاً (الجدول الرسمي)، ثم materials_costs كبديل
    $cost = null;

    // جلب من test_costs
    $stmt = $conn->prepare("
      SELECT
        COUNT(bt.test_id)                       AS cnt,
        COALESCE(SUM(tc.material_cost),  0)     AS mat,
        COALESCE(SUM(tc.labor_cost),     0)     AS lab,
        COALESCE(SUM(tc.overhead_cost),  0)     AS ovh
      FROM booking_tests bt
      LEFT JOIN test_costs tc ON tc.test_id = bt.test_id
      WHERE bt.booking_id = ?
    ");
    $stmt->bind_param('i', $booking_id);
    $stmt->execute();
    $row1 = $stmt->get_result()->fetch_assoc();

    // إذا كانت القيم كلها صفر، نجرب materials_costs
    $mat = (float)($row1['mat'] ?? 0);
    $lab = (float)($row1['lab'] ?? 0);
    $ovh = (float)($row1['ovh'] ?? 0);
    $cnt = (int)($row1['cnt'] ?? 0);

    if ($mat == 0 && $lab == 0) {
      try {
        $stmt2 = $conn->prepare("
          SELECT
            COUNT(bt.test_id)                         AS cnt,
            COALESCE(SUM(mc.materials_cost), 0)       AS mat,
            COALESCE(SUM(mc.labor_cost),     0)       AS lab,
            0                                          AS ovh
          FROM booking_tests bt
          LEFT JOIN materials_costs mc ON mc.analysis_id = bt.test_id
          WHERE bt.booking_id = ?
        ");
        $stmt2->bind_param('i', $booking_id);
        $stmt2->execute();
        $row2 = $stmt2->get_result()->fetch_assoc();
        $mat = (float)($row2['mat'] ?? 0);
        $lab = (float)($row2['lab'] ?? 0);
        $ovh = 0;
        $cnt = (int)($row2['cnt'] ?? $cnt);
      } catch(Throwable $e2) {}
    }

    // حفظ أو تحديث في booking_material_usage
    $stmt = $conn->prepare("
      INSERT INTO booking_material_usage
        (booking_id, analyst_id, tests_count, material_cost_total, labor_cost_total, overhead_cost_total, finalized_at)
      VALUES (?, ?, ?, ?, ?, ?, NOW())
      ON DUPLICATE KEY UPDATE
        analyst_id          = VALUES(analyst_id),
        tests_count         = VALUES(tests_count),
        material_cost_total = VALUES(material_cost_total),
        labor_cost_total    = VALUES(labor_cost_total),
        overhead_cost_total = VALUES(overhead_cost_total),
        finalized_at        = NOW()
    ");
    $stmt->bind_param('iiiddd', $booking_id, $analyst_id, $cnt, $mat, $lab, $ovh);
    $stmt->execute();
  }catch(Throwable $e){}

  json_out(['ok'=>true]);
}catch(Throwable $e){
  json_out(['ok'=>false,'msg'=>'خطأ DB'],500);
}
