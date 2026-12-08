<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';
$u = require_login(['analyst','admin']);
$body = read_json_body();
$booking_id = (int)($body['booking_id'] ?? ($_GET['booking_id'] ?? 0));
if($booking_id<=0) json_out(['ok'=>false,'msg'=>'missing booking_id'],400);
$conn = db();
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
$analyst_id = null;
try{
  $st = $conn->prepare('SELECT analyst_id FROM bookings WHERE id=? LIMIT 1');
  $st->bind_param('i',$booking_id); $st->execute();
  $r = $st->get_result()->fetch_assoc();
  if($r) $analyst_id = (int)$r['analyst_id'];
}catch(Throwable $e){}
$role = (string)($u['role'] ?? 'analyst');
try{
  $st = $conn->prepare('INSERT INTO barcode_print_logs (booking_id, analyst_id, printed_by_role, printed_at) VALUES (?,?,?,NOW())');
  $st->bind_param('iis',$booking_id,$analyst_id,$role);
  $st->execute();
  // حدّث حالة الحجز إلى printed إذا كان العمود موجود
  try{
    $dbRes = $conn->query("SELECT DATABASE() db");
    $db = $dbRes->fetch_assoc()['db'] ?? '';
    $stC = $conn->prepare("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=? AND TABLE_NAME='bookings' AND COLUMN_NAME='status' LIMIT 1");
    $stC->bind_param('s',$db);
    $stC->execute();
    $has = (bool)$stC->get_result()->fetch_row();
    if($has){
      $hasP = $conn->prepare("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=? AND TABLE_NAME='bookings' AND COLUMN_NAME='printed_at' LIMIT 1");
      $hasP->bind_param('s',$db); $hasP->execute();
      $hasPrintedAt = (bool)$hasP->get_result()->fetch_row();
      if($hasPrintedAt){
        $stB = $conn->prepare("UPDATE bookings SET status='printed', printed_at=NOW() WHERE id=?");
      }else{
        $stB = $conn->prepare("UPDATE bookings SET status='printed' WHERE id=?");
      }
      $stB->bind_param('i',$booking_id);
      $stB->execute();
    }
  }catch(Throwable $e){}
  json_out(['ok'=>true]);
}catch(Throwable $e){
  json_out(['ok'=>false,'msg'=>'DB error: '.$e->getMessage()],500);
}
