<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

$conn = db();

$uf = trim($_GET['uf_code'] ?? '');
$year = trim($_GET['year'] ?? '');
$month = trim($_GET['month'] ?? '');
$day = trim($_GET['day'] ?? '');
$analyst_id = (int)($_GET['analyst_id'] ?? 0);

try {
    $sql = "
        SELECT 
            MAX(b.id) AS id,
            b.uf_code,
            MAX(b.full_name) AS full_name,
            MAX(b.phone) AS phone,
            MAX(DATE(b.created_at)) AS created_date,
            SUM(b.total) AS total_price,
            GROUP_CONCAT(DISTINCT COALESCE(t.name, bt.test_name) SEPARATOR ' / ') AS tests_list
        FROM bookings b
        LEFT JOIN booking_tests bt ON bt.booking_id = b.id
        LEFT JOIN tests t ON t.id = bt.test_id
        WHERE b.uf_code IS NOT NULL AND b.uf_code != '' AND b.status IN ('printed', 'finalized')
    ";

    $params = [];
    $types = '';

    if ($uf !== '') { $sql .= " AND b.uf_code LIKE ?"; $params[] = "%{$uf}%"; $types .= 's'; }
    if ($year !== '') { $sql .= " AND YEAR(b.created_at) = ?"; $params[] = (int)$year; $types .= 'i'; }
    if ($month !== '') { $sql .= " AND MONTH(b.created_at) = ?"; $params[] = (int)$month; $types .= 'i'; }
    if ($day !== '') { $sql .= " AND DAY(b.created_at) = ?"; $params[] = (int)$day; $types .= 'i'; }
    if ($analyst_id > 0) { $sql .= " AND b.analyst_id = ?"; $params[] = $analyst_id; $types .= 'i'; }

    $sql .= " GROUP BY b.uf_code ORDER BY MAX(b.id) DESC LIMIT 1000";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $res = $stmt->get_result();

    $rows = [];
    while ($row = $res->fetch_assoc()) {
        $rows[] = [
            'id' => (int)$row['id'],
            'uf_code' => $row['uf_code'],
            'full_name' => $row['full_name'] ?? '—',
            'phone' => $row['phone'] ?? '—',
            'created_date' => $row['created_date'] ?? '—',
            'total_price' => (float)$row['total_price'],
            'tests_list' => $row['tests_list'] ?? '—'
        ];
    }

    echo json_encode(['ok' => true, 'rows' => $rows]);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'msg' => 'خطأ: ' . $e->getMessage()]);
}
?>