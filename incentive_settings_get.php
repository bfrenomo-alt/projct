<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$month = $_GET['month'] ?? date('Y-m');
$force_recalc = isset($_GET['force_recalc']) && $_GET['force_recalc'] === '1';

try {
    $conn = db();
    $conn->set_charset('utf8mb4');

    if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
        throw new Exception('صيغة الشهر غير صحيحة، يجب أن تكون YYYY-MM');
    }

    // جلب إعدادات الحوافز
    $settings = [];
    try {
        $res = $conn->query("SELECT setting_key, setting_value FROM incentive_settings");
        while ($row = $res->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    } catch (Throwable $e) {
        try {
            $res = $conn->query("SELECT `key`, `value` FROM incentive_settings");
            while ($row = $res->fetch_assoc()) {
                $settings[$row['key']] = $row['value'];
            }
        } catch (Throwable $e2) {
            $settings = [];
        }
    }

    $incentive_percent_default = (float)($settings['analyst_bonus_percent'] ?? 20);
    $deduct_material = (int)($settings['deduct_material_costs'] ?? 1);
    $deduct_labor = (int)($settings['deduct_labor_costs'] ?? 0);
    $deduct_overhead = (int)($settings['deduct_overhead_costs'] ?? 0);
    $min_bonus = (float)($settings['minimum_bonus_threshold'] ?? 0);

    // جلب المحللين + الراتب الأساسي + الهدف الشهري من analyst_targets
    $analysts = [];
    $sqlAnalysts = "
        SELECT
            a.id,
            a.name,
            a.commission_percent,
            a.is_active,
            a.is_deleted,
            COALESCE(t.base_salary, 0) AS base_salary,
            COALESCE(t.target_tests, 0) AS target_tests
        FROM analysts a
        LEFT JOIN analyst_targets t
            ON t.analyst_id = a.id
           AND t.target_month = ?
        WHERE COALESCE(a.is_deleted, 0) = 0
           OR COALESCE(a.is_active, 1) = 0  -- محللين محذوفين (غير نشطين) يظهرون أيضاً
        ORDER BY a.id ASC
    ";

    $stmtA = $conn->prepare($sqlAnalysts);
    $stmtA->bind_param("s", $month);
    $stmtA->execute();
    $resA = $stmtA->get_result();

    while ($a = $resA->fetch_assoc()) {
        $analysts[] = $a;
    }
    $stmtA->close();

    $rows = [];

    foreach ($analysts as $a) {
        $aid = (int)$a['id'];
        $name = (string)$a['name'];
        $commission = ((float)($a['commission_percent'] ?? 0) > 0)
            ? (float)$a['commission_percent']
            : $incentive_percent_default;

        $base_salary = (float)($a['base_salary'] ?? 0);
        $target_tests = (int)($a['target_tests'] ?? 0);

        // الدخل من الحجوزات
        $income = 0.0;
        $materials = 0.0;
        $labor = 0.0;
        $overhead = 0.0;

        try {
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
            $stmt->close();

            $income = (float)($data['income'] ?? 0);
            $materials = (float)($data['materials'] ?? 0);
            $labor = (float)($data['labor'] ?? 0);
            $overhead = (float)($data['overhead'] ?? 0);
        } catch (Throwable $e) {
            $income = 0.0;
            $materials = 0.0;
            $labor = 0.0;
            $overhead = 0.0;
        }

        // عدد الباركودات الفعلية
        $actual_barcodes = 0;
        try {
            $stmt2 = $conn->prepare("
                SELECT COUNT(*) AS actual_barcodes
                FROM barcode_print_logs
                WHERE analyst_id = ?
                  AND DATE_FORMAT(printed_at, '%Y-%m') = ?
            ");
            $stmt2->bind_param("is", $aid, $month);
            $stmt2->execute();
            $actual_barcodes = (int)($stmt2->get_result()->fetch_assoc()['actual_barcodes'] ?? 0);
            $stmt2->close();
        } catch (Throwable $e) {
            $actual_barcodes = 0;
        }

        $total_deductions = 0.0;
        if ($deduct_material) $total_deductions += $materials;
        if ($deduct_labor) $total_deductions += $labor;
        if ($deduct_overhead) $total_deductions += $overhead;

        $net = max(0, $income - $total_deductions);
        $incentive_amount = $net * ($commission / 100);

        if ($incentive_amount < $min_bonus && $income > 0) {
            $incentive_amount = $min_bonus;
        }

        $operation = $labor + $overhead;
        $final_salary = $base_salary + $incentive_amount;

        $rows[] = [
            'analyst_id' => $aid,
            'analyst_name' => $name,
            'base_salary' => $base_salary,
            'target_tests' => $target_tests,
            'income_total' => $income,
            'materials_total' => $materials,
            'operation_total' => $operation,
            'net_total' => $net,
            'incentive_percent' => $commission,
            'incentive_amount' => $incentive_amount,
            'actual_barcodes' => $actual_barcodes,
            'final_salary' => $final_salary
        ];
    }

    echo json_encode([
        'ok' => true,
        'rows' => $rows,
        'cached' => false,
        'month' => $month
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'msg' => 'خطأ بالسيرفر: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}