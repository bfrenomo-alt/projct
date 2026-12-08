<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

$in = json_decode(file_get_contents("php://input"), true);
if(!$in){
  echo json_encode(["ok"=>false,"msg"=>"Invalid JSON"]);
  exit;
}

$id = (int)($in["id"] ?? 0);
$is_active = (int)($in["is_active"] ?? 1);
$is_active = $is_active ? 1 : 0;

if($id <= 0){
  echo json_encode(["ok"=>false,"msg"=>"Invalid id"]);
  exit;
}

$stmt = $conn->prepare("UPDATE analysts SET is_active=? WHERE id=?");
$stmt->bind_param("ii", $is_active, $id);

if(!$stmt->execute()){
  echo json_encode(["ok"=>false,"msg"=>"DB error","error"=>$stmt->error]);
  exit;
}

echo json_encode(["ok"=>true, "is_active"=>$is_active]);