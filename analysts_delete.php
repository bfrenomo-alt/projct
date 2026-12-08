<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

$in = json_decode(file_get_contents("php://input"), true);
if (!$in) {
    json_out(["ok" => false, "msg" => "JSON خطأ"]);
}

$id = (int)($in["id"] ?? 0);
if ($id <= 0) {
    json_out(["ok" => false, "msg" => "ID خطأ"]);
}

$conn = db();

try {
    $conn->begin_transaction();

    // حذف من الخدمة فقط، بدون حذف فعلي من analysts
    $stmt = $conn->prepare("
        UPDATE analysts
        SET is_active = 0,
            is_on_leave = 1
        WHERE id = ?
    ");
    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        throw new Exception("فشل تحديث analyst");
    }

    // تعطيل حساب المستخدم حتى ما يگدر يدخل
    $stmt2 = $conn->prepare("
        UPDATE users
        SET is_active = 0
        WHERE analyst_id = ?
    ");
    $stmt2->bind_param("i", $id);

    if (!$stmt2->execute()) {
        throw new Exception("فشل تحديث user");
    }

    $conn->commit();

    json_out([
        "ok" => true,
        "msg" => "تم إخراج المحلل من الخدمة فقط مع الإبقاء على بياناته بالحجوزات والتقارير"
    ]);

} catch (Throwable $e) {
    $conn->rollback();
    json_out([
        "ok" => false,
        "msg" => "خطأ بالسيرفر: " . $e->getMessage()
    ]);
}