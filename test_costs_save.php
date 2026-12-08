<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

require_login(['admin']);
$conn = db();

$body = read_json_body();
$rows = $body['rows'] ?? null;

if (!is_array($rows)) {
    json_out(['ok' => false, 'msg' => 'بيانات خطأ'], 400);
}

try {
    // التأكد من وجود الجدول والأعمدة المناسبة
    $conn->query("CREATE TABLE IF NOT EXISTS materials_costs (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        analysis_id INT UNSIGNED NOT NULL UNIQUE,
        materials_cost DECIMAL(12,2) DEFAULT 0,
        labor_cost DECIMAL(12,2) DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $stmt = $conn->prepare("INSERT INTO materials_costs (analysis_id, materials_cost, labor_cost, is_active)
                            VALUES (?, ?, ?, ?)
                            ON DUPLICATE KEY UPDATE
                            materials_cost = VALUES(materials_cost),
                            labor_cost = VALUES(labor_cost),
                            is_active = VALUES(is_active)");

    foreach ($rows as $r) {
        $test_id = (int)($r['test_id'] ?? 0);
        if ($test_id <= 0) continue;

        $material = (float)($r['material_cost'] ?? 0);
        $labor = (float)($r['labor_cost'] ?? 0);
        $is_active = (int)($r['is_active'] ?? 1);

        $stmt->bind_param('iddi', $test_id, $material, $labor, $is_active);
        $stmt->execute();
    }

    json_out(['ok' => true, 'msg' => 'تم حفظ التكاليف في جدول materials_costs']);
} catch (Throwable $e) {
    json_out(['ok' => false, 'msg' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()], 500);
}