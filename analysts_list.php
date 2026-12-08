<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

// إذا طُلب include_all=1 نجيب الكل (محذوفين + نشطين) — يُستخدم في التقارير والفلاتر
$include_all = isset($_GET['include_all']) && $_GET['include_all'] === '1';

$where = $include_all ? "1=1" : "COALESCE(is_active, 1) = 1";

$sql = "SELECT
          id,
          name,
          first_name, father_name, mother_name, last_name,
          username,
          is_on_leave,
          is_active
        FROM analysts
        WHERE {$where}
        ORDER BY id DESC";

$res = $conn->query($sql);
if(!$res){
  echo json_encode(["ok"=>false,"msg"=>"DB error","error"=>$conn->error]);
  exit;
}

$rows = [];
while($row = $res->fetch_assoc()){
  $row["id"] = (int)$row["id"];
  $row["is_on_leave"] = (int)($row["is_on_leave"] ?? 0);
  $row["is_active"] = (int)($row["is_active"] ?? 1);
  $rows[] = $row;
}

echo json_encode(["ok"=>true,"rows"=>$rows]);
