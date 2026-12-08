<?php
require_once __DIR__ . '/config/auth.php';
require_login(['admin']);

$body = read_json_body();
$analyst_id = (int)($body['analyst_id'] ?? 0);
$is_on_leave = isset($body['is_on_leave']) ? (int)!!$body['is_on_leave'] : 0;
if(!$analyst_id) json_out(["ok"=>false,"msg"=>"missing analyst_id"], 400);

$conn = db();
$stmt = $conn->prepare("UPDATE analysts SET is_on_leave=? WHERE id=?");
$stmt->bind_param("ii", $is_on_leave, $analyst_id);
$stmt->execute();
json_out(["ok"=>true]);
