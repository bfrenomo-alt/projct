<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';
require_login(['admin']);
$conn = db();

try {
    $sql = "SELECT t.id AS test_id, t.name, COALESCE(t.price,0) AS price,
                   COALESCE(MAX(m.materials_cost),0) AS material_cost,
                   COALESCE(MAX(m.labor_cost),0) AS labor_cost,
                   0 AS overhead_cost,
                   COALESCE(MAX(m.is_active),1) AS is_active
            FROM tests t
            LEFT JOIN materials_costs m ON m.analysis_id = t.id
            GROUP BY t.id, t.name, t.price
            ORDER BY t.id ASC";

    $res = $conn->query($sql);
    if (!$res) throw new Exception($conn->error);

    $rows = [];
    while ($r = $res->fetch_assoc()) {
        $rows[] = [
            'test_id' => (int)$r['test_id'],
            'name' => $r['name'],
            'price' => (float)$r['price'],
            'material_cost' => (float)$r['material_cost'],
            'labor_cost' => (float)$r['labor_cost'],
            'overhead_cost' => (float)$r['overhead_cost'],
            'is_active' => (int)$r['is_active']
        ];
    }
    json_out(['ok' => true, 'rows' => $rows]);
} catch (Throwable $e) {
    json_out(['ok' => false, 'msg' => 'خطأ: ' . $e->getMessage()], 500);
}