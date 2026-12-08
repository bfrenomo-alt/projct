<?php
require_once __DIR__ . '/../config/db.php';

session_start();

header('Content-Type: application/json; charset=utf-8');

$analyst_id = $_POST['analyst_id'] ?? null;
$password   = $_POST['password'] ?? '';

if(!$analyst_id || !$password){
    echo json_encode(["ok"=>false,"msg"=>"بيانات ناقصة"]);
    exit;
}

$stmt = $conn->prepare("SELECT id,username,password FROM analysts WHERE id=? LIMIT 1");
$stmt->bind_param("i",$analyst_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if(!$res){
    echo json_encode(["ok"=>false,"msg"=>"المحلل غير موجود"]);
    exit;
}

if($password !== $res['password']){
    echo json_encode(["ok"=>false,"msg"=>"كلمة المرور غير صحيحة"]);
    exit;
}

$_SESSION['analyst_id']=$res['id'];
$_SESSION['role']="analyst";

echo json_encode(["ok"=>true]);