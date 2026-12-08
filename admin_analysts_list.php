<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

require_login(['admin']);
$conn = db();

try {
    // إذا طُلب include_all=1 نجيب الكل — يُستخدم في فلاتر قاعدة المرضى
    $include_all = isset($_GET['include_all']) && $_GET['include_all'] === '1';
    $where_active = $include_all ? "1=1" : "COALESCE(a.is_active, 1) = 1";

    $sql = "
        SELECT 
            a.id,
            a.name,
            a.first_name,
            a.father_name,
            a.mother_name,
            a.last_name,
            a.username,
            a.is_on_leave,
            a.is_active,
            a.qualification,
            a.university,
            a.birth_day,
            a.birth_month,
            a.birth_year,
            a.address,
            a.has_experience,
            a.experience_years,
            a.created_at,
            COALESCE(a.can_visit_outside, 0) AS can_visit_outside,
            COALESCE(u.role, 'analyst') AS role
        FROM analysts a
        LEFT JOIN users u ON a.id = u.analyst_id
        WHERE {$where_active}
        ORDER BY a.id DESC
    ";

    $res = $conn->query($sql);

    $rows = [];
    while ($r = $res->fetch_assoc()) {
        $rows[] = [
            'id' => (int)$r['id'],
            'name' => $r['name'] ?? '',
            'first_name' => $r['first_name'] ?? '',
            'father_name' => $r['father_name'] ?? '',
            'mother_name' => $r['mother_name'] ?? '',
            'last_name' => $r['last_name'] ?? '',
            'username' => $r['username'] ?? '',
            'role' => $r['role'] ?? 'analyst',
            'is_on_leave' => (int)($r['is_on_leave'] ?? 0),
            'is_active' => (int)($r['is_active'] ?? 1),
            'qualification' => $r['qualification'] ?? '—',
            'university' => $r['university'] ?? '—',
            'birth_day' => $r['birth_day'] ?? '--',
            'birth_month' => $r['birth_month'] ?? '--',
            'birth_year' => $r['birth_year'] ?? '--',
            'address' => $r['address'] ?? '—',
            'has_experience' => $r['has_experience'] ?? 'لا',
            'experience_years' => (int)($r['experience_years'] ?? 0),
            'created_at' => $r['created_at'] ?? '—',
            'can_visit_outside' => (int)($r['can_visit_outside'] ?? 0)
        ];
    }

    echo json_encode(['ok' => true, 'rows' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    echo json_encode([
        'ok' => false,
        'msg' => 'خطأ: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}