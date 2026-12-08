<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['analyst','admin']);
$body = read_json_body();
$booking_id = (int)($body['booking_id'] ?? 0);
$results = $body['results'] ?? null;
$notes = (string)($body['notes'] ?? '');

if(!$booking_id || !is_array($results)) json_out(["ok"=>false,"msg"=>"بيانات خطأ"], 400);

$conn = db();

if($u['role']==='analyst'){
  $stmt = $conn->prepare("SELECT analyst_id FROM bookings WHERE id=?");
  $stmt->bind_param("i", $booking_id);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  if(!$row) json_out(["ok"=>false,"msg"=>"غير موجود"], 404);
  if((int)$row['analyst_id'] !== (int)$u['analyst_id']) json_out(["ok"=>false,"msg"=>"ممنوع"], 403);
}

$results_json = json_encode($results, JSON_UNESCAPED_UNICODE);

$stmt = $conn->prepare("SELECT id FROM results_final WHERE booking_id=? LIMIT 1");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if($row){
  $rid = (int)$row['id'];
  $stmt = $conn->prepare("UPDATE results_final SET results_json=?, notes=?, updated_at=NOW() WHERE id=?");
  $stmt->bind_param("ssi", $results_json, $notes, $rid);
  $stmt->execute();
  json_out(["ok"=>true, "id"=>$rid]);
}

$analyst_id = (int)($u['analyst_id'] ?? 0);
$stmt = $conn->prepare("INSERT INTO results_final (booking_id, analyst_id, results_json, notes, created_at, updated_at) VALUES (?,?,?,?,NOW(),NOW())");
$stmt->bind_param("iiss", $booking_id, $analyst_id, $results_json, $notes);
$stmt->execute();
json_out(["ok"=>true, "id"=>(int)$conn->insert_id]);
