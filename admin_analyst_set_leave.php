<?php
require_once __DIR__ . '/config/auth.php';
require_login(['admin']);

$body = read_json_body();
$analyst_id = (int)($body['analyst_id'] ?? 0);
$is_on_leave = (int)($body['is_on_leave'] ?? 0);
if(!$analyst_id) json_out(["ok"=>false,"msg"=>"missing analyst_id"], 400);

$conn = db();
$is_on_leave = $is_on_leave ? 1 : 0;

$st = $conn->prepare("UPDATE analysts SET is_on_leave=? WHERE id=?");
$st->bind_param("ii", $is_on_leave, $analyst_id);
$st->execute();

json_out(["ok"=>true]);
