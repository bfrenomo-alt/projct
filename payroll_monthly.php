<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

require_login(['admin']);
$conn = db();

$ym = trim((string)($_GET['ym'] ?? ''));
if(!preg_match('/^\d{4}-\d{2}$/', $ym)) $ym = date('Y-m');

// جلب الإعدادات من قاعدة البيانات
$settings = [];
$res = $conn->query("SELECT setting_key, setting_value FROM incentive_settings");
if($res){
    while($r = $res->fetch_assoc()) $settings[$r['setting_key']] = $r['setting_value'];
}

$deduct_material = (int)($settings['deduct_material_costs'] ?? 0) === 1;

try {
    $rows = [];
    $resA = $conn->query("SELECT id, name, commission_percent FROM analysts");
    
    while($a = $resA->fetch_assoc()) {
        $aid = $a['id'];
        
        // حساب إجمالي الدخل لهذا المحلل من جدول الحجوزات
        $stmt = $conn->prepare("SELECT SUM(total) as gross FROM bookings WHERE analyst_id = ? AND DATE_FORMAT(created_at, '%Y-%m') = ? AND status != 'cancelled'");
        $stmt->bind_param("is", $aid, $ym);
        $stmt->execute();
        $gross = (float)($stmt->get_result()->fetch_assoc()['gross'] ?? 0);

        // حساب الحوافز
        $bonus_pct = (float)$a['commission_percent'];
        $analyst_bonus = $gross * ($bonus_pct / 100);

        // --- الجزء المهم: حفظ البيانات في الجدول الذي كان فارغاً ---
        if($gross > 0) {
            $save = $conn->prepare("INSERT INTO analyst_monthly_incentives 
                (month_key, analyst_id, analyst_name, income_total, net_total, incentive_percent, incentive_amount) 
                VALUES (?, ?, ?, ?, ?, ?, ?) 
                ON DUPLICATE KEY UPDATE 
                income_total = VALUES(income_total), 
                incentive_amount = VALUES(incentive_amount)");
            
            $save->bind_param("sisdddd", $ym, $aid, $a['name'], $gross, $gross, $bonus_pct, $analyst_bonus);
            $save->execute();
        }

        $rows[] = [
            "name" => $a['name'],
            "gross_income" => $gross,
            "analyst_bonus" => $analyst_bonus
        ];
    }

    echo json_encode(["status" => "success", "data" => $rows]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}