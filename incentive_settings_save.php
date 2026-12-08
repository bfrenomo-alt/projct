<?php
// api/incentive_settings_save.php

require_once 'db.php';
header('Content-Type: application/json; charset=utf-8');

$input = file_get_contents('php://input');
$data = json_decode($input, true);

$month = $data['month'] ?? date('Y-m');
$rows = $data['rows'] ?? [];

if (empty($rows)) {
    echo json_encode(['ok' => false, 'msg' => 'لا توجد بيانات للحفظ']);
    exit;
}

try {
    // إعداد استعلام الحفظ (يحدّث البيانات إذا كانت موجودة مسبقاً)
    $sql = "INSERT INTO analyst_targets (analyst_id, target_month, base_salary, target_tests) 
            VALUES (?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE 
            base_salary = VALUES(base_salary), 
            target_tests = VALUES(target_tests)";
            
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("خطأ في تحضير الاستعلام: " . $conn->error);

    // المرور على المصفوفة وحفظ كل محلل
    foreach ($rows as $row) {
        $analyst_id = (int)$row['analyst_id'];
        $base_salary = (float)$row['base_salary'];
        $target_tests = (int)$row['target_tests'];

        // "isdi" تعني: integer, string, double, integer
        $stmt->bind_param("isdi", $analyst_id, $month, $base_salary, $target_tests);
        $stmt->execute();
    }

    echo json_encode(['ok' => true]);

} catch (Exception $e) {
    echo json_encode(['ok' => false, 'msg' => 'خطأ في الحفظ: ' . $e->getMessage()]);
}
?>