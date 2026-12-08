<?php
// api/analysts_get.php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

try {
    $conn = db();
    $outside_only = (int)($_GET['outside_only'] ?? 0) === 1;

    $sql = "
        SELECT
            a.id,
            a.name,
            a.first_name,
            a.father_name,
            a.last_name,
            a.username,
            COALESCE(a.is_active, 1) AS is_active,
            COALESCE(a.is_on_leave, 0) AS is_on_leave,
            COALESCE(a.can_visit_outside, 0) AS can_visit_outside
        FROM analysts a
        INNER JOIN users u ON a.id = u.analyst_id   -- نربط مع جدول المستخدمين
        WHERE COALESCE(a.is_active, 1) = 1
          AND u.role = 'analyst'                    -- المهم: بس اللي دورهم محلل وليس تقني
        ORDER BY a.id DESC
    ";

    $res = $conn->query($sql);
    if (!$res) {
        json_out(['ok' => false, 'msg' => $conn->error], 500);
    }

    $rows = [];
    while ($row = $res->fetch_assoc()) {
        if ((int)$row['is_on_leave'] === 1) {
            continue;
        }
        if ($outside_only && (int)$row['can_visit_outside'] !== 1) {
            continue;
        }

        $fullName = trim((string)($row['name'] ?? ''));
        if ($fullName === '') {
            $parts = array_filter([
                trim((string)($row['first_name'] ?? '')),
                trim((string)($row['father_name'] ?? '')),
                trim((string)($row['last_name'] ?? '')),
            ]);
            $fullName = trim(implode(' ', $parts));
        }
        if ($fullName === '') {
            $fullName = trim((string)($row['username'] ?? ''));
        }
        if ($fullName === '') {
            $fullName = 'محلل ' . (int)$row['id'];
        }

        $rows[] = [
            'id' => (int)$row['id'],
            'name' => $fullName,
            'full_name' => $fullName,
            'is_active' => 1,
            'is_on_leave' => 0,
            'can_visit_outside' => (int)$row['can_visit_outside'],
        ];
    }

    json_out(['ok' => true, 'rows' => $rows, 'analysts' => $rows]);
} catch (Throwable $e) {
    json_out(['ok' => false, 'rows' => [], 'analysts' => [], 'msg' => $e->getMessage()], 500);
}