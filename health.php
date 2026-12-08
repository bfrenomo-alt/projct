<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

try {
  $conn = db();
  $db = $conn->query('SELECT DATABASE() db, NOW() now_time')->fetch_assoc();
  $tables = [];
  $res = $conn->query('SHOW TABLES');
  while($r = $res->fetch_row()) $tables[] = $r[0];

  json_out([
    'ok' => true,
    'db' => $db,
    'tables' => $tables,
    'connection' => 'نجح الاتصال'
  ]);
} catch (Throwable $e) {
  json_out(['ok'=>false,'msg'=>$e->getMessage()], 500);
}
