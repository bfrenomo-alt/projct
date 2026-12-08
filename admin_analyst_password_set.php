<?php
require_once __DIR__ . '/config/auth.php';
require_login(['admin']);

$body = read_json_body();
$analyst_id = (int)($body['analyst_id'] ?? 0);
$new_pass = (string)($body['new_password'] ?? '');
if(!$analyst_id || $new_pass==='') json_out(["ok"=>false,"msg"=>"missing fields"], 400);

$conn = db();
$ph = password_hash_safe($new_pass);
// قد يكون المحلل موجود بجدول analysts لكن ما عنده حساب بجدول users
$stmt = $conn->prepare("UPDATE users SET password_hash=? WHERE role='analyst' AND analyst_id=?");
$stmt->bind_param("si", $ph, $analyst_id);
$stmt->execute();

if ($stmt->affected_rows === 0) {
  // سوِّ حساب تلقائياً إذا ما موجود
  $u = 'analyst_' . $analyst_id;
  $role = 'analyst';
  $is_active = 1;
  $ins = $conn->prepare("INSERT INTO users (username, role, analyst_id, password_hash, is_active) VALUES (?,?,?,?,?)");
  $ins->bind_param("ssisi", $u, $role, $analyst_id, $ph, $is_active);
  $ins->execute();
}

json_out(["ok"=>true]);
