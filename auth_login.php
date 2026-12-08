<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

session_start();

$in = json_decode(file_get_contents("php://input"), true);
if(!$in) { echo json_encode(["ok"=>false, "msg"=>"بيانات غير صالحة"]); exit; }

$role = $in['role'] ?? 'analyst';
$username = trim($in['username'] ?? '');
$password = $in['password'] ?? '';

$conn = db();

// ==========================================
// 1. دخول مدير النظام / التقني
// ==========================================
if ($role === 'admin') {
    if($username === '' || $password === '') {
        echo json_encode(["ok"=>false, "msg"=>"يرجى إدخال اسم المستخدم وكلمة المرور"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username, password_hash, is_active FROM users WHERE role='admin' AND username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        echo json_encode(["ok"=>false, "msg"=>"اسم المستخدم أو كلمة المرور غير صحيحة"]); exit;
    }
    if (!(int)$row['is_active']) {
        echo json_encode(["ok"=>false, "msg"=>"عذراً، هذا الحساب غير نشط"]); exit;
    }
    
    // فحص كلمة السر (مشفّرة أو عادية)
    if (!password_verify_safe($password, $row['password_hash']) && $password !== $row['password_hash']) {
        echo json_encode(["ok"=>false, "msg"=>"اسم المستخدم أو كلمة المرور غير صحيحة"]); exit;
    }

    // حفظ الجلسة بالطريقة الأصلية المضمونة
    $_SESSION['user'] = [
        'id' => (int)$row['id'],
        'username' => (string)$row['username'],
        'role' => 'admin',
        'analyst_id' => null,
        'name' => (string)$row['username']
    ];
    
    echo json_encode(["ok"=>true]);
    exit;
}

// ==========================================
// 2. دخول المحلل
// ==========================================
if ($role === 'analyst') {
    $analyst_id = (int)($in['analyst_id'] ?? 0);
    if($analyst_id === 0 || $username === '' || $password === '') {
        echo json_encode(["ok"=>false, "msg"=>"يرجى اختيار الاسم وإدخال اسم المستخدم وكلمة المرور"]);
        exit;
    }

    // جلب البيانات من جدول المستخدمين والمحللين
    $stmt = $conn->prepare("SELECT u.id, u.username, u.password_hash, u.is_active as user_active,
                                   a.id as analyst_id, a.name, a.is_on_leave, a.is_active
                            FROM users u
                            JOIN analysts a ON a.id = u.analyst_id
                            WHERE u.role='analyst' AND u.analyst_id=?
                            LIMIT 1");
    $stmt->bind_param('i', $analyst_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        echo json_encode(["ok"=>false, "msg"=>"بيانات الدخول غير صحيحة"]); exit;
    }

    // الشرط القوي مالتك: إذا اسم المستخدم المكتوب لا يطابق المخزون!
    if (strtolower($row['username']) !== strtolower($username)) {
        echo json_encode(["ok"=>false, "msg"=>"عفواً، اسم المستخدم لا يطابق المحلل المختار من القائمة!"]);
        exit;
    }

    if (!(int)$row['user_active'] || !(int)$row['is_active']) {
        echo json_encode(["ok"=>false, "msg"=>"حساب معطل"]); exit;
    }
    if ((int)$row['is_on_leave']) {
        echo json_encode(["ok"=>false, "msg"=>"المحلل في إجازة"]); exit;
    }
    if (!password_verify_safe($password, $row['password_hash']) && $password !== $row['password_hash']) {
        echo json_encode(["ok"=>false, "msg"=>"كلمة المرور غير صحيحة"]); exit;
    }

    // حفظ الجلسة بالطريقة الأصلية المضمونة
    $_SESSION['user'] = [
        'id' => (int)$row['id'],
        'username' => (string)$row['username'],
        'role' => 'analyst',
        'analyst_id' => (int)$row['analyst_id'],
        'name' => (string)$row['name']
    ];

    echo json_encode(["ok"=>true]);
    exit;
}

echo json_encode(["ok"=>false, "msg"=>"Role غير معروف"]);