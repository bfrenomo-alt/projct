<?php
require_once __DIR__ . '/config/auth.php';
require_login(['admin']);

$body = read_json_body();
$conn = db();

$id = (int)($body['id'] ?? 0);
$name = trim((string)($body['name'] ?? ''));
$username = trim((string)($body['username'] ?? ''));
$password = (string)($body['password'] ?? '');
$commission_percent = (int)($body['commission_percent'] ?? 0);
$is_active = (int)($body['is_active'] ?? 1);
$is_on_leave = (int)($body['is_on_leave'] ?? 0);

$commission_percent = max(0, min(100, $commission_percent));
$is_active = $is_active ? 1 : 0;
$is_on_leave = $is_on_leave ? 1 : 0;

if($name === '' || $username === '') json_out(["ok"=>false,"msg"=>"missing fields"], 400);

$conn->begin_transaction();

if($id > 0){
  $st = $conn->prepare("UPDATE analysts SET name=?, is_active=?, is_on_leave=?, commission_percent=? WHERE id=?");
  $st->bind_param("siiii", $name, $is_active, $is_on_leave, $commission_percent, $id);
  $st->execute();

  // upsert user
  $st = $conn->prepare("SELECT id FROM users WHERE role='analyst' AND analyst_id=? LIMIT 1");
  $st->bind_param("i", $id);
  $st->execute();
  $row = $st->get_result()->fetch_assoc();
  if($row){
    $uid = (int)$row['id'];
    if($password !== ''){
      $ph = password_hash_safe($password);
      $st2 = $conn->prepare("UPDATE users SET username=?, password_hash=?, is_active=? WHERE id=?");
      $st2->bind_param("ssii", $username, $ph, $is_active, $uid);
      $st2->execute();
    }else{
      $st2 = $conn->prepare("UPDATE users SET username=?, is_active=? WHERE id=?");
      $st2->bind_param("sii", $username, $is_active, $uid);
      $st2->execute();
    }
  }else{
    if($password === '') $password = "123456"; // افتراضي إذا المستخدم نسي يحط كلمة سر
    $ph = password_hash_safe($password);
    $role = "analyst";
    $st2 = $conn->prepare("INSERT INTO users (username, role, password_hash, is_active, analyst_id) VALUES (?,?,?,?,?)");
    $st2->bind_param("sssii", $username, $role, $ph, $is_active, $id);
    $st2->execute();
  }

  $conn->commit();
  json_out(["ok"=>true, "id"=>$id]);
}

// insert new analyst
$st = $conn->prepare("INSERT INTO analysts (name, is_active, is_on_leave, commission_percent) VALUES (?,?,?,?)");
$st->bind_param("siii", $name, $is_active, $is_on_leave, $commission_percent);
$st->execute();
$new_id = (int)$conn->insert_id;

if($password === '') $password = "123456";
$ph = password_hash_safe($password);
$role = "analyst";
$st2 = $conn->prepare("INSERT INTO users (username, role, password_hash, is_active, analyst_id) VALUES (?,?,?,?,?)");
$st2->bind_param("sssii", $username, $role, $ph, $is_active, $new_id);
$st2->execute();

$conn->commit();
json_out(["ok"=>true, "id"=>$new_id, "default_password_used"=>($body['password'] ?? '')==='' ]);
