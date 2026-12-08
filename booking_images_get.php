<?php
// api/booking_images_get.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = require_login(['analyst', 'admin']);

$booking_id = (int)($_GET['booking_id'] ?? 0);
if (!$booking_id) {
    echo json_encode(['ok' => false, 'msg' => 'ID مفقود'], JSON_UNESCAPED_UNICODE);
    exit;
}

$conn = db();

$stmt = $conn->prepare("
    SELECT id, file_name, file_path, doc_date, doc_year, doc_month, doc_day
    FROM booking_previous_docs
    WHERE booking_id = ?
    ORDER BY id ASC
");

if (!$stmt) {
    echo json_encode([
        'ok' => false,
        'msg' => 'فشل تحضير الاستعلام: ' . $conn->error
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt->bind_param("i", $booking_id);
$stmt->execute();
$res = $stmt->get_result();

$images = [];
while ($row = $res->fetch_assoc()) {
    $images[] = [
        'id' => (int)$row['id'],
        'file_name' => $row['file_name'] ?? '',
        'file_path' => $row['file_path'] ?? '',
        'doc_date' => $row['doc_date'],
        'doc_year' => isset($row['doc_year']) ? (int)$row['doc_year'] : null,
        'doc_month' => isset($row['doc_month']) ? (int)$row['doc_month'] : null,
        'doc_day' => isset($row['doc_day']) ? (int)$row['doc_day'] : null
    ];
}

echo json_encode([
    'ok' => true,
    'images' => $images
], JSON_UNESCAPED_UNICODE);