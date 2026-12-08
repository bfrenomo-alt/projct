<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

try {
  $conn = db();

  $conn->query("CREATE TABLE IF NOT EXISTS uf_discounts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uf_code VARCHAR(60) NOT NULL,
    discount_percent TINYINT UNSIGNED NOT NULL DEFAULT 0,
    img_path VARCHAR(255) NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_uf (uf_code)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

  $q = trim($_GET['q'] ?? '');
  if($q !== ''){
    $like = '%'.strtoupper($q).'%';
    $st = $conn->prepare('SELECT uf_code, discount_percent, img_path, updated_at FROM uf_discounts WHERE uf_code LIKE ? ORDER BY updated_at DESC LIMIT 500');
    $st->bind_param('s', $like);
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
  } else {
    $rows = $conn->query('SELECT uf_code, discount_percent, img_path, updated_at FROM uf_discounts ORDER BY updated_at DESC LIMIT 500')->fetch_all(MYSQLI_ASSOC);
  }

  json_out(['ok'=>true, 'rows'=>$rows]);
} catch (Throwable $e) {
  json_out(['ok'=>false, 'msg'=>'خطأ DB'], 500);
}
