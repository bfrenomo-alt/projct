<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';
require_login(['admin']);
$conn = db();

$uf = trim($_GET['uf_code'] ?? '');
if ($uf === '') { echo json_encode(['ok' => false, 'msg' => 'رمز المريض مفقود']); exit; }

try {
    // 1. جلب معلومات المريض
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE uf_code = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param('s', $uf); $stmt->execute();
    $patient = $stmt->get_result()->fetch_assoc();
    if (!$patient) { echo json_encode(['ok' => false, 'msg' => 'المريض غير موجود']); exit; }

    $patient['age'] = !empty($patient['birth_date']) ? (new DateTime($patient['birth_date']))->diff(new DateTime('today'))->y : 'غير معروف';
    $patient['gender'] = ($patient['gender'] === 'female') ? 'أنثى' : 'ذكر';

    // 2. جلب الزيارات المكتملة + وقت الطباعة الفعلي + النتائج
    $stmtVisits = $conn->prepare("
        SELECT b.id, 
               COALESCE(b.printed_at, b.finalized_at, b.created_at) AS report_time, 
               b.barcode_text AS barcode, 
               b.total, 
               rf.results_json
        FROM bookings b
        LEFT JOIN results_final rf ON rf.booking_id = b.id
        WHERE b.uf_code = ? AND b.status = 'printed'
        ORDER BY b.id DESC
    ");
    $stmtVisits->bind_param('s', $uf); $stmtVisits->execute();
    $resVisits = $stmtVisits->get_result();
    
    $visits = [];
    while ($v = $resVisits->fetch_assoc()) {
        $b_id = $v['id'];
        $results_data = json_decode($v['results_json'] ?? '{}', true);
        
        // جلب التحاليل الخاصة بهاي الزيارة
        $stT = $conn->prepare("SELECT t.id, COALESCE(t.name, bt.test_name) as name FROM booking_tests bt LEFT JOIN tests t ON t.id = bt.test_id WHERE bt.booking_id = ?");
        $stT->bind_param('i', $b_id); $stT->execute();
        $resT = $stT->get_result();
        
        $tests_list = [];
        while($t = $resT->fetch_assoc()) {
            $val = $results_data[$t['id']] ?? '—';
            $tests_list[] = [
                'name' => $t['name'],
                'result' => $val
            ];
        }
        
        $v['tests_details'] = $tests_list;
        $visits[] = $v;
    }

    echo json_encode(['ok' => true, 'patient' => $patient, 'visits' => $visits]);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'msg' => 'خطأ: ' . $e->getMessage()]);
}
?>