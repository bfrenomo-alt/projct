<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

date_default_timezone_set('Asia/Baghdad');

$conn = db();
$conn->query("SET time_zone = '+03:00'");

$status     = trim($_GET['status'] ?? '');
$analyst_id = (int)($_GET['analyst_id'] ?? 0);
$q          = trim($_GET['q'] ?? '');
$from       = trim($_GET['from'] ?? '');
$to         = trim($_GET['to'] ?? '');

try {

    // ✅ إذا ماكو فلتر تاريخ → خليه اليوم الحالي
    if ($from === '' && $to === '') {
        $today = date('Y-m-d');
        $from = $today;
        $to = $today;
    }

    $sql = "
        SELECT
            b.*,
            DATE_FORMAT(b.created_at, '%Y-%m-%d %H:%i') AS safe_date,
            DATE(b.created_at) AS report_date,
            COALESCE(
                NULLIF(TRIM(CONCAT_WS(' ',
                    a.first_name,
                    a.father_name,
                    a.mother_name,
                    a.last_name
                )), ''),
                NULLIF(TRIM(a.name), ''),
                NULLIF(TRIM(a.username), ''),
                '—'
            ) AS analyst_name
        FROM bookings b
        LEFT JOIN analysts a ON a.id = b.analyst_id
        WHERE 1=1
    ";

    $params = [];
    $types  = '';

    if ($from !== '') {
        $sql .= " AND DATE(b.created_at) >= ?";
        $params[] = $from;
        $types .= 's';
    }

    if ($to !== '') {
        $sql .= " AND DATE(b.created_at) <= ?";
        $params[] = $to;
        $types .= 's';
    }

    if ($status !== '') {
        $sql .= " AND b.status = ?";
        $params[] = $status;
        $types .= 's';
    }

    if ($analyst_id > 0) {
        $sql .= " AND b.analyst_id = ?";
        $params[] = $analyst_id;
        $types .= 'i';
    }

    if ($q !== '') {
        $search = "%{$q}%";
        $sql .= " AND (
            b.full_name LIKE ?
            OR b.phone LIKE ?
            OR b.uf_code LIKE ?
        )";
        $params[] = $search;
        $params[] = $search;
        $params[] = $search;
        $types .= 'sss';
    }

    $sql .= " ORDER BY b.created_at DESC, b.id DESC LIMIT 5000";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        http_response_code(500);
        echo json_encode([
            'ok' => false,
            'msg' => 'فشل تحضير الاستعلام: ' . $conn->error
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    $rows = [];
    while ($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }

    echo json_encode([
        'ok' => true,
        'rows' => $rows,
        'filters' => [
            'from' => $from,
            'to' => $to,
            'status' => $status,
            'analyst_id' => $analyst_id,
            'q' => $q
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'msg' => 'خطأ بالسيرفر: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
    exit;
}