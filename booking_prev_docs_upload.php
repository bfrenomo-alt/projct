<?php
// api/booking_prev_docs_upload.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config/db.php';

function log_debug($msg) {
    file_put_contents(__DIR__ . '/upload_log.txt', date('Y-m-d H:i:s') . " - " . $msg . "\n", FILE_APPEND);
}

log_debug("=== بدء طلب جديد ===");
log_debug("POST: " . print_r($_POST, true));
log_debug("FILES: " . print_r($_FILES, true));

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        log_debug("خطأ: طريقة غير POST");
        echo json_encode(["ok" => false, "msg" => "طريقة غير مدعومة"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $booking_id = (int)($_POST['booking_id'] ?? 0);
    if ($booking_id <= 0) {
        log_debug("خطأ: booking_id مفقود أو غير صحيح");
        echo json_encode(["ok" => false, "msg" => "معرف الحجز مفقود"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $conn = db();
    if (!$conn) {
        log_debug("خطأ: فشل الاتصال بقاعدة البيانات");
        echo json_encode(["ok" => false, "msg" => "فشل الاتصال بقاعدة البيانات"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $checkStmt = $conn->prepare("SELECT id FROM bookings WHERE id = ? LIMIT 1");
    $checkStmt->bind_param("i", $booking_id);
    $checkStmt->execute();
    $checkRes = $checkStmt->get_result();
    if ($checkRes->num_rows === 0) {
        log_debug("خطأ: الحجز $booking_id غير موجود");
        echo json_encode(["ok" => false, "msg" => "الحجز غير موجود"], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $checkStmt->close();

    $root = realpath(__DIR__ . "/..");
    $uploadDir = $root . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . "prev_docs";

    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
            log_debug("فشل إنشاء المجلد: $uploadDir");
            echo json_encode(["ok" => false, "msg" => "فشل إنشاء مجلد الرفع"], JSON_UNESCAPED_UNICODE);
            exit;
        }
        log_debug("تم إنشاء المجلد: $uploadDir");
    }

    $saved = [];
    $errors = [];

    for ($i = 1; $i <= 10; $i++) {
        $key = "prev_file" . $i;

        if (!isset($_FILES[$key]) || $_FILES[$key]['error'] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $f = $_FILES[$key];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "$key خطأ رفع (كود: {$f['error']})";
            log_debug("$key خطأ رفع: {$f['error']}");
            continue;
        }

        $tmp = $f['tmp_name'];
        if (!is_uploaded_file($tmp)) {
            $errors[] = "$key ليس ملفاً مرفوعاً صحيحاً";
            log_debug("$key ليس ملفاً مرفوعاً صحيحاً");
            continue;
        }

        $mime = mime_content_type($tmp);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif'
        ];

        if (!isset($allowed[$mime])) {
            $errors[] = "$key نوع الملف غير مسموح: $mime";
            log_debug("$key نوع الملف غير مسموح: $mime");
            continue;
        }

        $ext = $allowed[$mime];
        $name = "b{$booking_id}_" . date('Ymd_His') . "_{$i}_" . bin2hex(random_bytes(4)) . "." . $ext;
        $dest = $uploadDir . DIRECTORY_SEPARATOR . $name;

        if (!move_uploaded_file($tmp, $dest)) {
            $errors[] = "$key فشل نقل الملف";
            log_debug("$key فشل نقل الملف إلى $dest");
            continue;
        }

        $relPath = "uploads/prev_docs/$name";
        $fileName = $name;

        $doc_day   = isset($_POST["doc_day_$i"])   ? (int)$_POST["doc_day_$i"]   : null;
        $doc_month = isset($_POST["doc_month_$i"]) ? (int)$_POST["doc_month_$i"] : null;
        $doc_year  = isset($_POST["doc_year_$i"])  ? (int)$_POST["doc_year_$i"]  : null;

        $doc_date = null;
        if ($doc_year && $doc_month && $doc_day) {
            $doc_date = sprintf("%04d-%02d-%02d", $doc_year, $doc_month, $doc_day);
        }

        $insStmt = $conn->prepare("
            INSERT INTO booking_previous_docs
            (booking_id, file_name, file_path, doc_day, doc_month, doc_year, doc_date, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        if (!$insStmt) {
            $errorMsg = "فشل تحضير الاستعلام: " . $conn->error;
            $errors[] = "$key $errorMsg";
            log_debug("$key $errorMsg");
            continue;
        }

        $insStmt->bind_param(
            "issiiis",
            $booking_id,
            $fileName,
            $relPath,
            $doc_day,
            $doc_month,
            $doc_year,
            $doc_date
        );

        if ($insStmt->execute()) {
            $saved[] = $relPath;
            log_debug("تم إدراج السجل بنجاح: $relPath");
        } else {
            $errorMsg = "فشل الإدراج: " . $insStmt->error;
            $errors[] = "$key $errorMsg";
            log_debug("$key $errorMsg");
        }

        $insStmt->close();
    }

    echo json_encode([
        "ok" => count($saved) > 0,
        "saved_count" => count($saved),
        "saved" => $saved,
        "errors" => $errors
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    log_debug("استثناء عام: " . $e->getMessage() . " في " . $e->getFile() . ":" . $e->getLine());
    echo json_encode([
        "ok" => false,
        "msg" => "خطأ داخلي: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}