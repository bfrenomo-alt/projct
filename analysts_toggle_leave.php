<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

$in = json_decode(file_get_contents("php://input"), true);
if(!$in) json_out(["ok"=>false,"msg"=>"JSON خطأ"]);

$id = (int)($in["id"] ?? 0);
$is_on_leave = (int)($in["is_on_leave"] ?? 0);
$is_on_leave = $is_on_leave ? 1 : 0;

if($id <= 0) json_out(["ok"=>false,"msg"=>"ID خطأ"]);

$conn = db();
$stmt = $conn->prepare("UPDATE analysts SET is_on_leave=? WHERE id=?");
$stmt->bind_param("ii", $is_on_leave, $id);

if(!$stmt->execute()) json_out(["ok"=>false,"msg"=>"خطأ DB"]);

json_out(["ok"=>true, "is_on_leave"=>$is_on_leave]);
