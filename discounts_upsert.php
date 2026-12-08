<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

function clamp_int($v,$min,$max){
  $v = (int)$v;
  if($v<$min) return $min;
  if($v>$max) return $max;
  return $v;
}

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

  $body = json_decode(file_get_contents('php://input'), true);
  if(!is_array($body)) $body = $_POST;

  $uf = strtoupper(trim($body['uf_code'] ?? ($body['uf'] ?? '')));
  $disc = clamp_int($body['discount_percent'] ?? ($body['disc'] ?? 0), 0, 100);

  if($uf === '') {
    json_out(['ok'=>false,'msg'=>'رمز مطلوب'], 400);
  }

  $img_path = null;
  if(isset($_FILES['photo']) && is_array($_FILES['photo']) && ($_FILES['photo']['error'] ?? 1) === UPLOAD_ERR_OK){
    $tmp = $_FILES['photo']['tmp_name'];
    $ext = pathinfo($_FILES['photo']['name'] ?? '', PATHINFO_EXTENSION);
    $ext = strtolower($ext);
    if(!in_array($ext, ['jpg','jpeg','png','webp','gif'], true)) $ext = 'jpg';

    $dir = __DIR__ . '/../uploads/discounts';
    if(!is_dir($dir)) mkdir($dir, 0777, true);

    $fname = 'uf_'.preg_replace('/[^A-Z0-9\-]/', '_', $uf).'_'.date('Ymd_His').'.'.$ext;
    $dest = $dir . '/' . $fname;
    if(!move_uploaded_file($tmp, $dest)){
      json_out(['ok'=>false,'msg'=>'فشل رفع الصورة'], 500);
    }
    $img_path = 'uploads/discounts/'.$fname;
  }

  if($img_path !== null){
    $st = $conn->prepare('INSERT INTO uf_discounts (uf_code, discount_percent, img_path) VALUES (?,?,?)
      ON DUPLICATE KEY UPDATE discount_percent=VALUES(discount_percent), img_path=VALUES(img_path)');
    $st->bind_param('sis', $uf, $disc, $img_path);
  } else {
    $st = $conn->prepare('INSERT INTO uf_discounts (uf_code, discount_percent) VALUES (?,?)
      ON DUPLICATE KEY UPDATE discount_percent=VALUES(discount_percent)');
    $st->bind_param('si', $uf, $disc);
  }
  $st->execute();

  json_out(['ok'=>true, 'uf_code'=>$uf, 'discount_percent'=>$disc, 'img_path'=>$img_path]);

} catch (Throwable $e) {
  json_out(['ok'=>false,'msg'=>'خطأ DB'],500);
}
