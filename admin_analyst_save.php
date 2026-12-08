<?php
require_once __DIR__ . '/config/auth.php';
require_login(['admin']);

$body = read_json_body();
$id = (int)($body['id'] ?? 0);
$name = trim((string)($body['name'] ?? ''));
$username = trim((string)($body['username'] ?? ''));
$commission_percent = (int)($body['commission_percent'] ?? 0);
$is_active = isset($body['is_active']) ? (int)!!$body['is_active'] : 1;
$password = (string)($body['password'] ?? ''); // اختياري عند التعديل

if($name === '' || $username === '') json_out(["ok"=>false,"msg"=>"missing fields"], 400);
$commission_percent = max(0, min(100, $commission_percent));

$conn = db();
$conn->begin_transaction();

if($id){
  $stmt = $conn->prepare("UPDATE analysts SET name=?, is_active=?, commission_percent=? WHERE id=?");
  $stmt->bind_param("siii", $name, $is_active, $commission_percent, $id);
  $stmt->execute();

  // users row
  $u = $conn->prepare("SELECT id FROM users WHERE role='analyst' AND analyst_id=? LIMIT 1");
  $u->bind_param("i", $id);
  $u->execute();
  $row = $u->get_result()->fetch_assoc();
  if($row){
    $uid = (int)$row['id'];
    if($password !== ''){
      $ph = password_hash_safe($password);
      $up = $conn->prepare("UPDATE users SET username=?, password_hash=?, is_active=? WHERE id=?");
      $up->bind_param("ssii", $username, $ph, $is_active, $uid);
      $up->execute();
    }else{
      $up = $conn->prepare("UPDATE users SET username=?, is_active=? WHERE id=?");
      $up->bind_param("sii", $username, $is_active, $uid);
      $up->execute();
    }
  }else{
    // اذا ما موجود user انشئه
    $ph = password_hash_safe($password !== '' ? $password : '123456');
    $ins = $conn->prepare("INSERT INTO users (username, role, analyst_id, password_hash, is_active) VALUES (?,?,?,?,?)");
    $role='analyst';
    $ins->bind_param("ssisi", $username, $role, $id, $ph, $is_active);
    $ins->execute();
  }

  $conn->commit();
  json_out(["ok"=>true, "id"=>$id]);
}

// create new
$insA = $conn->prepare("INSERT INTO analysts (name, is_active, is_on_leave, commission_percent) VALUES (?,?,0,?)");
$insA->bind_param("sii", $name, $is_active, $commission_percent);
$insA->execute();
$new_id = (int)$conn->insert_id;

$ph = password_hash_safe($password !== '' ? $password : '123456');
$insU = $conn->prepare("INSERT INTO users (username, role, analyst_id, password_hash, is_active) VALUES (?,?,?,?,?)");
$role='analyst';
$insU->bind_param("ssisi", $username, $role, $new_id, $ph, $is_active);
$insU->execute();

$conn->commit();
json_out(["ok"=>true, "id"=>$new_id]);
