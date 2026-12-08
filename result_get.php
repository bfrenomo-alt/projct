<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['analyst','admin']);
$booking_id = (int)($_GET['booking_id'] ?? 0);
if(!$booking_id) json_out(["ok"=>false,"msg"=>"ID مفقود"], 400);

$conn = db();
$stmt = $conn->prepare("SELECT * FROM results_final WHERE booking_id=? LIMIT 1");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if(!$row) json_out(["ok"=>true, "result"=>null]);

$row['results'] = json_decode($row['results_json'] ?? "{}", true);
unset($row['results_json']);

json_out(["ok"=>true, "result"=>$row]);
