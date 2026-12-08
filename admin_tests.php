<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

require_login(['admin']);

$conn = db();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  try {
    $res = $conn->query("SELECT id, name, price, description, is_active FROM tests ORDER BY id DESC");
    
    if (!$res) {
      throw new Exception("خطأ في الاستعلام: " . $conn->error);
    }
    
    $rows = [];
    while ($r = $res->fetch_assoc()) {
      $r['id'] = (int)$r['id'];
      $r['price'] = (int)$r['price'];
      $r['is_active'] = (int)$r['is_active'];
      $rows[] = $r;
    }
    
    json_out(['ok' => true, 'rows' => $rows]);
  } catch (Throwable $e) {
    json_out(['ok' => false, 'msg' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()], 500);
  }
}

if ($method === 'POST') {
  try {
    $body = read_json_body();
    
    $id = (int)($body['id'] ?? 0);
    $name = trim((string)($body['name'] ?? ''));
    $price = (int)($body['price'] ?? 0);
    $description = trim((string)($body['description'] ?? ''));
    $is_active = (int)($body['is_active'] ?? 1);
    
    if ($name === '' || $price < 0) {
      json_out(['ok' => false, 'msg' => 'بيانات غير صحيحة'], 400);
    }
    
    if ($id > 0) {
      $stmt = $conn->prepare("UPDATE tests SET name=?, price=?, description=?, is_active=? WHERE id=?");
      $stmt->bind_param("sisii", $name, $price, $description, $is_active, $id);
      $stmt->execute();
      json_out(['ok' => true, 'id' => $id]);
    } else {
      $stmt = $conn->prepare("INSERT INTO tests (name, price, description, is_active) VALUES (?,?,?,?)");
      $stmt->bind_param("sisi", $name, $price, $description, $is_active);
      $stmt->execute();
      json_out(['ok' => true, 'id' => $conn->insert_id]);
    }
  } catch (Throwable $e) {
    json_out(['ok' => false, 'msg' => 'خطأ: ' . $e->getMessage()], 500);
  }
}

if ($method === 'DELETE') {
  try {
    $body = read_json_body();
    $id = (int)($body['id'] ?? 0);
    
    if ($id <= 0) {
      json_out(['ok' => false, 'msg' => 'معرف غير صحيح'], 400);
    }
    
    $stmt = $conn->prepare("DELETE FROM tests WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    json_out(['ok' => true, 'msg' => 'تم الحذف بنجاح']);
  } catch (Throwable $e) {
    json_out(['ok' => false, 'msg' => 'خطأ: ' . $e->getMessage()], 500);
  }
}

json_out(['ok' => false, 'msg' => 'طريقة غير مدعومة'], 405);
