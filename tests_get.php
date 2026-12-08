<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

$conn = db();
$res = $conn->query("SELECT id, name, price, description FROM tests WHERE is_active=1 ORDER BY id DESC");
$tests = [];
while($row = $res->fetch_assoc()){
  $row['id'] = (int)$row['id'];
  $row['price'] = (int)$row['price'];
  $tests[] = $row;
}

json_out(["ok"=>true, "tests"=>$tests]);
