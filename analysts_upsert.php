<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/db.php';

function out(array $data): void {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents("php://input");
$in = json_decode($raw, true);

if (!is_array($in)) {
    out(["ok" => false, "msg" => "JSON خطأ"]);
}

$conn = db();
$conn->set_charset("utf8mb4");

// قراءة الحقول
$id = (int)($in["id"] ?? 0);

$first_name  = trim((string)($in["first_name"] ?? ""));
$father_name = trim((string)($in["father_name"] ?? ""));
$mother_name = trim((string)($in["mother_name"] ?? ""));
$last_name   = trim((string)($in["last_name"] ?? ""));
$username    = trim((string)($in["username"] ?? ""));
$password    = isset($in["password"]) ? (string)$in["password"] : null;

$is_on_leave = (int)($in["is_on_leave"] ?? 0);
$role        = in_array(($in["role"] ?? 'analyst'), ['admin', 'analyst'], true) ? $in["role"] : 'analyst';

$qualification    = trim((string)($in["qualification"] ?? 'بكلوريوس'));
$university       = trim((string)($in["university"] ?? ""));
$birth_day        = (int)($in["birth_day"] ?? 0);
$birth_month      = (int)($in["birth_month"] ?? 0);
$birth_year       = (int)($in["birth_year"] ?? 0);
$address          = trim((string)($in["address"] ?? ""));
$has_experience   = trim((string)($in["has_experience"] ?? 'لا'));
$experience_years = (int)($in["experience_years"] ?? 0);

// هذا أهم سطر حتى الداخلي/الخارجي يشتغل مضبوط
$can_visit_outside = isset($in["can_visit_outside"]) ? (int)$in["can_visit_outside"] : 0;

// تنظيفات بسيطة
$can_visit_outside = $can_visit_outside === 1 ? 1 : 0;
$is_on_leave = $is_on_leave === 1 ? 1 : 0;
$experience_years = max(0, $experience_years);

$name = trim(preg_replace('/\s+/', ' ', "$first_name $father_name $mother_name $last_name"));

if ($first_name === '' || $father_name === '' || $last_name === '') {
    out(["ok" => false, "msg" => "يرجى إدخال الاسم الأول واسم الأب واللقب على الأقل"]);
}

if ($username === '') {
    out(["ok" => false, "msg" => "اسم المستخدم مطلوب"]);
}

$hash = null;
if ($password !== null && $password !== '') {
    $hash = password_hash_safe($password);
}

// إذا إضافة جديدة لازم كلمة مرور
if ($id === 0 && !$hash) {
    out(["ok" => false, "msg" => "كلمة السر مطلوبة عند إضافة موظف جديد"]);
}

try {
    $conn->begin_transaction();

    // ==========================================
    // 1) فحص تكرار اسم المستخدم
    // ==========================================
    $is_duplicate = false;

    if ($id > 0) {
        // فحص بجدول analysts
        $chk1 = $conn->prepare("SELECT id FROM analysts WHERE username = ? AND id != ? LIMIT 1");
        $chk1->bind_param("si", $username, $id);
        $chk1->execute();
        $res1 = $chk1->get_result();
        if ($res1 && $res1->num_rows > 0) {
            $is_duplicate = true;
        }
        $chk1->close();

        // فحص بجدول users
        $chk2 = $conn->prepare("SELECT id FROM users WHERE username = ? AND (analyst_id != ? OR analyst_id IS NULL) LIMIT 1");
        $chk2->bind_param("si", $username, $id);
        $chk2->execute();
        $res2 = $chk2->get_result();
        if ($res2 && $res2->num_rows > 0) {
            $is_duplicate = true;
        }
        $chk2->close();
    } else {
        // فحص بجدول analysts
        $chk1 = $conn->prepare("SELECT id FROM analysts WHERE username = ? LIMIT 1");
        $chk1->bind_param("s", $username);
        $chk1->execute();
        $res1 = $chk1->get_result();
        if ($res1 && $res1->num_rows > 0) {
            $is_duplicate = true;
        }
        $chk1->close();

        // فحص بجدول users
        $chk2 = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $chk2->bind_param("s", $username);
        $chk2->execute();
        $res2 = $chk2->get_result();
        if ($res2 && $res2->num_rows > 0) {
            $is_duplicate = true;
        }
        $chk2->close();
    }

    if ($is_duplicate) {
        $conn->rollback();
        out([
            "ok" => false,
            "msg" => "اسم المستخدم '{$username}' مستخدم ومحجوز لموظف آخر، اختر اسمًا مختلفًا"
        ]);
    }

    // ==========================================
    // 2) إضافة
    // ==========================================
    if ($id === 0) {
        $sql = "INSERT INTO analysts (
                    name,
                    first_name,
                    father_name,
                    mother_name,
                    last_name,
                    username,
                    password_hash,
                    is_on_leave,
                    is_active,
                    qualification,
                    university,
                    birth_day,
                    birth_month,
                    birth_year,
                    address,
                    has_experience,
                    experience_years,
                    can_visit_outside
                ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("فشل تحضير استعلام إضافة analysts: " . $conn->error);
        }

        $is_active = 1;

        $stmt->bind_param(
            "sssssssiissiiissii",
            $name,
            $first_name,
            $father_name,
            $mother_name,
            $last_name,
            $username,
            $hash,
            $is_on_leave,
            $is_active,
            $qualification,
            $university,
            $birth_day,
            $birth_month,
            $birth_year,
            $address,
            $has_experience,
            $experience_years,
            $can_visit_outside
        );

        if (!$stmt->execute()) {
            throw new Exception("فشل إضافة المحلل: " . $stmt->error);
        }

        $new_id = (int)$conn->insert_id;
        $stmt->close();

        // إضافة بجدول users
        $stmt2 = $conn->prepare("
            INSERT INTO users (username, role, analyst_id, password_hash, is_active)
            VALUES (?, ?, ?, ?, ?)
        ");
        if (!$stmt2) {
            throw new Exception("فشل تحضير استعلام إضافة users: " . $conn->error);
        }

        $stmt2->bind_param("ssisi", $username, $role, $new_id, $hash, $is_active);

        if (!$stmt2->execute()) {
            throw new Exception("فشل إضافة المستخدم: " . $stmt2->error);
        }

        $stmt2->close();
        $conn->commit();

        out(["ok" => true, "id" => $new_id]);
    }

    // ==========================================
    // 3) تعديل
    // ==========================================
    if ($hash) {
        $sql = "UPDATE analysts SET
                    name = ?,
                    first_name = ?,
                    father_name = ?,
                    mother_name = ?,
                    last_name = ?,
                    username = ?,
                    is_on_leave = ?,
                    qualification = ?,
                    university = ?,
                    birth_day = ?,
                    birth_month = ?,
                    birth_year = ?,
                    address = ?,
                    has_experience = ?,
                    experience_years = ?,
                    password_hash = ?,
                    can_visit_outside = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("فشل تحضير استعلام تعديل analysts: " . $conn->error);
        }

        $stmt->bind_param(
            "ssssssissiiissisii",
            $name,
            $first_name,
            $father_name,
            $mother_name,
            $last_name,
            $username,
            $is_on_leave,
            $qualification,
            $university,
            $birth_day,
            $birth_month,
            $birth_year,
            $address,
            $has_experience,
            $experience_years,
            $hash,
            $can_visit_outside,
            $id
        );
    } else {
        $sql = "UPDATE analysts SET
                    name = ?,
                    first_name = ?,
                    father_name = ?,
                    mother_name = ?,
                    last_name = ?,
                    username = ?,
                    is_on_leave = ?,
                    qualification = ?,
                    university = ?,
                    birth_day = ?,
                    birth_month = ?,
                    birth_year = ?,
                    address = ?,
                    has_experience = ?,
                    experience_years = ?,
                    can_visit_outside = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("فشل تحضير استعلام تعديل analysts: " . $conn->error);
        }

        $stmt->bind_param(
            "ssssssissiiissiii",
            $name,
            $first_name,
            $father_name,
            $mother_name,
            $last_name,
            $username,
            $is_on_leave,
            $qualification,
            $university,
            $birth_day,
            $birth_month,
            $birth_year,
            $address,
            $has_experience,
            $experience_years,
            $can_visit_outside,
            $id
        );
    }

    if (!$stmt->execute()) {
        throw new Exception("فشل تعديل المحلل: " . $stmt->error);
    }
    $stmt->close();

    // ==========================================
    // 4) تحديث أو إنشاء users بشكل صحيح
    // ==========================================
    $checkUser = $conn->prepare("SELECT id FROM users WHERE analyst_id = ? LIMIT 1");
    $checkUser->bind_param("i", $id);
    $checkUser->execute();
    $userRes = $checkUser->get_result();
    $userExists = $userRes && $userRes->num_rows > 0;
    $checkUser->close();

    if ($userExists) {
        if ($hash) {
            $stmt2 = $conn->prepare("
                UPDATE users
                SET username = ?, password_hash = ?, role = ?
                WHERE analyst_id = ?
            ");
            if (!$stmt2) {
                throw new Exception("فشل تحضير تحديث users: " . $conn->error);
            }

            $stmt2->bind_param("sssi", $username, $hash, $role, $id);
        } else {
            $stmt2 = $conn->prepare("
                UPDATE users
                SET username = ?, role = ?
                WHERE analyst_id = ?
            ");
            if (!$stmt2) {
                throw new Exception("فشل تحضير تحديث users: " . $conn->error);
            }

            $stmt2->bind_param("ssi", $username, $role, $id);
        }

        if (!$stmt2->execute()) {
            throw new Exception("فشل تحديث المستخدم: " . $stmt2->error);
        }
        $stmt2->close();
    } else {
        $fallback_hash = $hash ?: password_hash_safe("12345678A");

        $ins = $conn->prepare("
            INSERT INTO users (username, role, analyst_id, password_hash, is_active)
            VALUES (?, ?, ?, ?, 1)
        ");
        if (!$ins) {
            throw new Exception("فشل تحضير إنشاء users البديل: " . $conn->error);
        }

        $ins->bind_param("ssis", $username, $role, $id, $fallback_hash);

        if (!$ins->execute()) {
            throw new Exception("فشل إنشاء المستخدم البديل: " . $ins->error);
        }
        $ins->close();
    }

    $conn->commit();
    out(["ok" => true, "id" => $id]);

} catch (Throwable $e) {
    if ($conn && $conn->errno !== null) {
        try {
            $conn->rollback();
        } catch (Throwable $ignore) {
        }
    }

    out([
        "ok" => false,
        "msg" => "خطأ بالسيرفر: " . $e->getMessage()
    ]);
}