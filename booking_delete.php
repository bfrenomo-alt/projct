<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['admin']);
$body = read_json_body();
$booking_id = (int)($body['booking_id'] ?? 0);
if($booking_id<=0) json_out(['ok'=>false,'msg'=>'ID مفقود'],400);

$conn = db();
$stmt = $conn->prepare("SELECT status FROM bookings WHERE id=? LIMIT 1");
$stmt->bind_param("i",$booking_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if(!$row) json_out(['ok'=>false,'msg'=>'غير موجود'],404);
$status = (string)$row['status'];

if(in_array($status, ['finalized','printed'], true)){
  json_out(['ok'=>false,'msg'=>'لا يمكن حذف حجز مثبت'],403);
}

$conn->begin_transaction();
try{
  $conn->query("DELETE FROM booking_tests WHERE booking_id=".(int)$booking_id);
  $conn->query("DELETE FROM barcodes WHERE booking_id=".(int)$booking_id);
  try{ $conn->query("DELETE FROM results_final WHERE booking_id=".(int)$booking_id); }catch(Throwable $e){}
  try{ $conn->query("DELETE FROM barcode_print_logs WHERE booking_id=".(int)$booking_id); }catch(Throwable $e){}
  $conn->query("DELETE FROM bookings WHERE id=".(int)$booking_id." LIMIT 1");
  $conn->commit();
}catch(Throwable $e){
  $conn->rollback();
  json_out(['ok'=>false,'msg'=>'خطأ حذف'],500);
}

json_out(['ok'=>true,'msg'=>'تم الحذف']);
