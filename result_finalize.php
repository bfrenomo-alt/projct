<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['analyst','admin']);
$body = read_json_body();
$booking_id = (int)($body['booking_id'] ?? 0);
if(!$booking_id) json_out(["ok"=>false,"msg"=>"ID مفقود"], 400);

$conn = db();

if($u['role']==='analyst'){
  $stmt = $conn->prepare("SELECT analyst_id FROM bookings WHERE id=?");
  $stmt->bind_param("i", $booking_id);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  if(!$row) json_out(["ok"=>false,"msg"=>"غير موجود"], 404);
  if((int)$row['analyst_id'] !== (int)$u['analyst_id']) json_out(["ok"=>false,"msg"=>"ممنوع"], 403);
}

$stmt = $conn->prepare("UPDATE results_final SET finalized_at=NOW(), sent_to_tech=1, updated_at=NOW() WHERE booking_id=?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();

try{
  $stmt = $conn->prepare("UPDATE bookings SET status='finalized', finalized_at=NOW() WHERE id=?");
  $stmt->bind_param('i',$booking_id);
  $stmt->execute();
}catch(Throwable $e){}

json_out(["ok"=>true]);
