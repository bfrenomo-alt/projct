<?php
// api/calculate_monthly_incentives.php
require_once __DIR__ . '/config/db.php';
header('Content-Type: application/json; charset=utf-8');

$secret_key = '123';   // غير المفتاح حسب رغبتك
$key = $_GET['key'] ?? '';
if ($key !== $secret_key) {
    echo json_encode(['ok' => false, 'msg' => 'مفتاح خطأ']);
    exit;
}

$month = $_GET['month'] ?? '';
if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
    echo json_encode(['ok' => false, 'msg' => 'صيغة الشهر غير صحيحة (YYYY-MM)']);
    exit;
}

$conn = db();

// جلب إعدادات الحوافز
$settings = [];
$res = $conn->query("SELECT setting_key, setting_value FROM incentive_settings");
while ($row = $res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$incentive_percent_default = (float)($settings['analyst_bonus_percent'] ?? 20);
$deduct_material = (int)($settings['deduct_material_costs'] ?? 1);
$deduct_labor = (int)($settings['deduct_labor_costs'] ?? 0);
$deduct_overhead = (int)($settings['deduct_overhead_costs'] ?? 0);
$min_bonus = (float)($settings['minimum_bonus_threshold'] ?? 0);

// جلب المحللين النشطين
$analysts = [];
$resA = $conn->query("SELECT id, name, commission_percent FROM analysts");
while ($a = $resA->fetch_assoc()) {
    $analysts[] = $a;
}

$inserted = 0;

foreach ($analysts as $a) {
    $aid = $a['id'];
    $name = $a['name'];
    $commission = $a['commission_percent'] > 0 ? (float)$a['commission_percent'] : $incentive_percent_default;

    // استعلام الدخل والتكاليف
    $stmt = $conn->prepare("
        SELECT 
            COALESCE(SUM(b.total), 0) AS income,
            COALESCE(SUM(tc.material_cost), 0) AS materials,
            COALESCE(SUM(tc.labor_cost), 0) AS labor,
            COALESCE(SUM(tc.overhead_cost), 0) AS overhead
        FROM bookings b
        LEFT JOIN booking_tests bt ON bt.booking_id = b.id
        LEFT JOIN test_costs tc ON tc.test_id = bt.test_id
        WHERE b.analyst_id = ? 
            AND DATE_FORMAT(b.created_at, '%Y-%m') = ? 
            AND b.status IN ('finalized', 'printed')
    ");
    $stmt->bind_param("is", $aid, $month);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    $income = (float)$data['income'];
    $materials = (float)$data['materials'];
    $labor = (float)$data['labor'];
    $overhead = (float)$data['overhead'];

    // عدد الباركودات المطبوعة (المنجز الفعلي)
    $stmtB = $conn->prepare("
        SELECT COUNT(DISTINCT b.id) AS barcodes_count
        FROM barcodes b
        JOIN bookings bk ON bk.id = b.booking_id
        WHERE bk.analyst_id = ? 
            AND DATE_FORMAT(b.created_at, '%Y-%m') = ?
            AND bk.status IN ('finalized', 'printed')
    ");
    $stmtB->bind_param("is", $aid, $month);
    $stmtB->execute();
    $bCount = (int)$stmtB->get_result()->fetch_assoc()['barcodes_count'];

    // الخصومات
    $total_deductions = 0;
    if ($deduct_material) $total_deductions += $materials;
    if ($deduct_labor) $total_deductions += $labor;
    if ($deduct_overhead) $total_deductions += $overhead;

    $net = max(0, $income - $total_deductions);

    // الحافز
    $incentive_amount = $net * ($commission / 100);
    if ($incentive_amount < $min_bonus && $income > 0) {
        $incentive_amount = $min_bonus;
    }

    $operation = $labor + $overhead;

    // إدراج أو تحديث في جدول monthly_incentives
    $ins = $conn->prepare("
        INSERT INTO monthly_incentives 
        (analyst_id, month_year, income_total, materials_total, operation_total, actual_barcodes, net_total, incentive_percent, incentive_amount)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            income_total = VALUES(income_total),
            materials_total = VALUES(materials_total),
            operation_total = VALUES(operation_total),
            actual_barcodes = VALUES(actual_barcodes),
            net_total = VALUES(net_total),
            incentive_percent = VALUES(incentive_percent),
            incentive_amount = VALUES(incentive_amount)
    ");
    $ins->bind_param("isdddidid", $aid, $month, $income, $materials, $operation, $bCount, $net, $commission, $incentive_amount);
    if ($ins->execute()) {
        $inserted++;
    }
}

echo json_encode(['ok' => true, 'msg' => "تم تخزين حوافز $inserted محللين للشهر $month (مع عدد الباركودات) في جدول monthly_incentives", 'month' => $month]);
$conn->close();