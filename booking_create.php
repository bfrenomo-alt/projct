<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
header('Content-Type: application/json; charset=utf-8');

function clamp_int($v, $min, $max): int {
    $v = (int)$v;
    return min(max($v, $min), $max);
}

function get_setting(mysqli $conn, string $key, string $default = ''): string {
    $stmt = $conn->prepare("SELECT v FROM settings WHERE k = ? LIMIT 1");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return isset($res['v']) ? (string)$res['v'] : $default;
}

try {
    $conn = db();

    $body = json_decode(file_get_contents('php://input'), true);
    if (!is_array($body)) {
        json_out(['ok' => false, 'msg' => 'JSON خطأ'], 400);
    }

    $full_name = trim($body['full_name'] ?? '');
    $phone = trim($body['phone'] ?? '');
    $birth_date = trim($body['birth_date'] ?? '');
    $gender = (($body['gender'] ?? 'male') === 'female') ? 'female' : 'male';
    $analyst_id = (int)($body['analyst_id'] ?? 0);
    $visit_date = trim($body['visit_date'] ?? ''); // YYYY-MM-DD
    // استخراج رقم اليوم من التاريخ الكامل
    $visit_ts  = $visit_date ? strtotime($visit_date) : time();
    $visit_day = (int)date('j', $visit_ts);  // رقم اليوم 1-31
    $visit_month = (int)date('n', $visit_ts); // الشهر
    $visit_year  = (int)date('Y', $visit_ts); // السنة
    $visit_time = trim($body['visit_time'] ?? '');
    $draw_place = (($body['draw_place'] ?? 'inside') === 'outside') ? 'outside' : 'inside';
    
    // عدد الصور (مثلاً 7 صور بعد الفلترة)
    $uploaded_images_count = clamp_int((int)($body['uploaded_images_count'] ?? 0), 0, 10);
    $test_ids = $body['test_ids'] ?? [];

    if (
        $full_name === '' || $phone === '' || $birth_date === '' ||
        !$analyst_id || !$visit_day || $visit_time === '' ||
        !is_array($test_ids) || count($test_ids) === 0
    ) {
        json_out(['ok' => false, 'msg' => 'بيانات ناقصة'], 400);
    }

    // جلب إعدادات النظام العامة
    // photo_discount_start هو الرقم اللي يبدأ بعده الخصم (مثل ما كلت انت: 4)
    $photo_discount_start = clamp_int((int)get_setting($conn, 'photo_discount_start', '4'), 1, 10);
    $outside_fee = max(0, (int)get_setting($conn, 'outside_fee', '15000'));
    $max_discount = clamp_int((int)get_setting($conn, 'max_discount', '100'), 0, 100);
    $promo_threshold = max(0, (int)get_setting($conn, 'promo_threshold', '50000'));
    $promo_percent = clamp_int((int)get_setting($conn, 'promo_percent', '0'), 0, 100);

    if ($draw_place !== 'outside') $outside_fee = 0;

    // التحقق من صحة التحاليل وحساب المجموع (Subtotal)
    $test_ids = array_unique(array_filter(array_map('intval', $test_ids)));
    if (count($test_ids) === 0) {
        json_out(['ok' => false, 'msg' => 'اختر تحليل'], 400);
    }

    $inList = implode(',', $test_ids);
    $resT = $conn->query("SELECT id, name, price FROM tests WHERE id IN ($inList) AND is_active = 1");

    $valid_ids = [];
    $subtotal = 0;
    while ($row = $resT->fetch_assoc()) {
        $tid = (int)$row['id'];
        $valid_ids[] = $tid;
        $subtotal += (int)$row['price'];
    }

    if (count($valid_ids) === 0) {
        json_out(['ok' => false, 'msg' => 'تحليل غير صحيح'], 400);
    }

    // ==============================================
    // حساب خصم الصور - نفس منطق الـ frontend
    // ==============================================
    $photo_discount_amount    = 0;
    $discount_percent_applied = 0;

    if ($uploaded_images_count > $photo_discount_start) {
        $steps = [25, 40, 60, 75, 85, 95, 100, 100, 100, 100];
        $extra = $uploaded_images_count - $photo_discount_start;
        $idx   = min($extra - 1, count($steps) - 1);
        $raw   = $steps[$idx];
        $discount_percent_applied = min($raw, $max_discount);

        $total_before_disc     = $subtotal + $outside_fee;
        $photo_discount_amount = (int) round($total_before_disc * ($discount_percent_applied / 100));
    }

    $discount_percent = $discount_percent_applied;

    // ==========================================
    // حساب الخصومات والمبلغ النهائي
    // ==========================================
    $promo_discount = ($promo_percent > 0 && $subtotal >= $promo_threshold)
        ? (int) round($subtotal * ($promo_percent / 100))
        : 0;

    $total_before = $subtotal + $outside_fee;
    $all_discount = $photo_discount_amount + $promo_discount;

    $max_allowed = (int) round($total_before * ($max_discount / 100));
    if ($all_discount > $max_allowed) $all_discount = $max_allowed;

    $total = max(0, $total_before - $all_discount);

    // إنشاء الرموز
    $uf = 'UF-' . date('ymd') . '-' . random_int(1000, 9999);
    $barcode_text = 'BC-' . str_pad((string)random_int(1, 999999), 6, '0', STR_PAD_LEFT);

// ── migration تلقائي: أضف visit_month و visit_year إن لم يكونا موجودين ──
try {
    $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS visit_month TINYINT UNSIGNED NULL");
    $conn->query("ALTER TABLE bookings ADD COLUMN IF NOT EXISTS visit_year  SMALLINT UNSIGNED NULL");
} catch(Throwable $e) {}

// ✅ توحيد صيغة الوقت
$visit_time_fixed = date('H:i:s', strtotime($visit_time));

// ✅ منع الحجز إذا الوقت محجوز
$check = $conn->prepare("
    SELECT COUNT(*)
    FROM bookings
    WHERE analyst_id  = ?
      AND visit_day   = ?
      AND visit_month = ?
      AND visit_year  = ?
      AND TIME(visit_time) = TIME(?)
      AND status != 'cancelled'
");
$check->bind_param("iiiis", $analyst_id, $visit_day, $visit_month, $visit_year, $visit_time_fixed);
$check->execute();
$check->bind_result($exists);
$check->fetch();
$check->close();

if ($exists > 0) {
    json_out(['ok' => false, 'msg' => 'هذا الوقت محجوز'], 400);
}
    $conn->begin_transaction();

    $stmt = $conn->prepare("
        INSERT INTO bookings (
            uf_code, barcode_text, full_name, phone, gender, birth_date,
            analyst_id, visit_day, visit_month, visit_year, visit_time, draw_place, prev_patient,
            subtotal, outside_fee, discount_percent, total, status
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");
    $prev_patient = $uploaded_images_count > 0 ? 1 : 0;
    $status = 'draft';
    $stmt->bind_param(
        "ssssssiiiissiiiiis",
        $uf, $barcode_text, $full_name, $phone, $gender, $birth_date,
        $analyst_id, $visit_day, $visit_month, $visit_year, $visit_time, $draw_place, $prev_patient,
        $subtotal, $outside_fee, $discount_percent, $total, $status
    );
    $stmt->execute();
    $booking_id = (int)$conn->insert_id;

    // إضافة المريض لجدول تتبع الحضور (حتى يشتغل زر حضر/لم يحضر للمحلل)
    try {
        $today_date = date('Y-m-d');
        $stmtAtt = $conn->prepare("INSERT INTO attendance_tracking (booking_id, expected_date, status) VALUES (?, ?, 'booked')");
        $stmtAtt->bind_param('is', $booking_id, $today_date);
        $stmtAtt->execute();
    } catch (Throwable $e) { /* تجاهل */ }

    foreach ($valid_ids as $tid) {
        $stmt = $conn->prepare("INSERT INTO booking_tests (booking_id, test_id) VALUES (?, ?)");
        $stmt->bind_param('ii', $booking_id, $tid);
        $stmt->execute();
    }

    try {
        $stmt = $conn->prepare("INSERT INTO barcodes (booking_id, barcode_text) VALUES (?, ?)");
        $stmt->bind_param('is', $booking_id, $barcode_text);
        $stmt->execute();
    } catch (Throwable $e) { /* تجاهل */ }

    try {
        $stmt = $conn->prepare("INSERT INTO results_final (booking_id, analyst_id) VALUES (?, ?)");
        $stmt->bind_param('ii', $booking_id, $analyst_id);
        $stmt->execute();
    } catch (Throwable $e) { /* تجاهل */ }

    $conn->commit();

    json_out([
        'ok' => true,
        'booking_id' => $booking_id,
        'uf_code' => $uf,
        'barcode_text' => $barcode_text,
        'subtotal' => $subtotal,
        'outside_fee' => $outside_fee,
        'discount_percent' => $discount_percent,
        'photo_discount_amount' => $photo_discount_amount,
        'uf_discount' => 0,
        'promo_discount' => $promo_discount,
        'total' => $total
    ]);

} catch (Throwable $e) {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->rollback();
    }
    json_out([
        'ok' => false,
        'msg' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
    ], 500);
}