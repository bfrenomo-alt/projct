<?php
/**
 * اتصال قاعدة البيانات المركزي + حماية إخراج JSON + تهيئة تلقائية للقاعدة/الجداول
 *
 * الفكرة: حتى لو المستخدم ما سوّى Import للـ SQL أو القاعدة مو موجودة،
 * النظام يسوي Create DB + استيراد sql/init.sql تلقائياً (طالما MySQL شغال واليوزر عنده صلاحية).
 */

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

const DB_HOST = "127.0.0.1";
const DB_USER = "root";
const DB_PASS = "";
const DB_NAME = "lab_system";

/** إخراج JSON آمن حتى لو صار خطأ */
function _json_fatal(array $data, int $code = 500): void {
  if (!headers_sent()) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
  }
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
}

/** يحوّل الأخطاء الشائعة إلى استثناءات (حتى ما تكسر JSON برسائل Warning) */
set_error_handler(function(int $severity, string $message, string $file = '', int $line = 0): bool {
  // تجاهل notices/deprecated حتى ما نكسر التطبيق بسبب تفصيل صغير
  if (in_array($severity, [E_NOTICE, E_USER_NOTICE, E_DEPRECATED, E_USER_DEPRECATED, E_STRICT], true)) {
    return false; // خله يروح للـ default handler (وغالباً ما راح يطبع لأنه display_errors=0)
  }
  throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function(Throwable $e): void {
  _json_fatal([
    'ok'  => false,
    'msg' => 'خطأ بالسيرفر: ' . $e->getMessage(),
  ], 500);
  exit;
});

register_shutdown_function(function(): void {
  $err = error_get_last();
  if (!$err) return;

  $fatalTypes = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR];
  if (!in_array($err['type'], $fatalTypes, true)) return;

  _json_fatal([
    'ok'   => false,
    'msg'  => 'خطأ قاتل بالسيرفر: ' . ($err['message'] ?? 'Unknown'),
    'file' => isset($err['file']) ? basename((string)$err['file']) : null,
    'line' => $err['line'] ?? null,
  ], 500);
  exit;
});

/**
 * تنفيذ ملف SQL كامل عبر multi_query
 */
function _run_sql_file(mysqli $conn, string $sql_path): void {
  if (!is_file($sql_path)) {
    throw new RuntimeException("ملف SQL غير موجود: " . $sql_path);
  }
  $sql = file_get_contents($sql_path);
  if ($sql === false || trim($sql) === '') {
    throw new RuntimeException("ملف SQL فارغ أو ما انقرا: " . $sql_path);
  }

  // إزالة BOM إن وجد
  $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);

  if (!$conn->multi_query($sql)) {
    throw new RuntimeException("فشل تنفيذ SQL: " . $conn->error);
  }

  // تفريغ النتائج المتعددة
  do {
    if ($res = $conn->store_result()) {
      $res->free();
    }
  } while ($conn->more_results() && $conn->next_result());

  if ($conn->errno) {
    throw new RuntimeException("SQL multi_query error: " . $conn->error);
  }
}

/**
 * إنشاء القاعدة + استيراد schema تلقائياً إذا القاعدة غير موجودة
 */
function _bootstrap_database(): mysqli {
  $server = @new mysqli(DB_HOST, DB_USER, DB_PASS);
  if ($server->connect_error) {
    throw new RuntimeException("تعذر الاتصال بـ MySQL: " . $server->connect_error);
  }
  $server->set_charset('utf8mb4');

  // إنشاء القاعدة إذا غير موجودة
  $dbNameEsc = $server->real_escape_string(DB_NAME);
  $createSql = "CREATE DATABASE IF NOT EXISTS `{$dbNameEsc}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
  if (!$server->query($createSql)) {
    throw new RuntimeException("فشل إنشاء قاعدة البيانات: " . $server->error);
  }

  if (!$server->select_db(DB_NAME)) {
    throw new RuntimeException("فشل اختيار قاعدة البيانات: " . $server->error);
  }

  // استيراد init.sql
  $sql_path = __DIR__ . '/../../sql/init.sql';
  _run_sql_file($server, $sql_path);

  return $server;
}

/**
 * يتأكد من وجود الجداول الأساسية (إذا DB موجودة بس فارغة)
 */
function _ensure_schema(mysqli $conn): void {
  static $checked = false;
  if ($checked) return;

  $checked = true;

  $res = $conn->query("SHOW TABLES LIKE 'analysts'");
  $has = $res && $res->num_rows > 0;
  if ($res) $res->free();

  if (!$has) {
    $sql_path = __DIR__ . '/../../sql/init.sql';
    _run_sql_file($conn, $sql_path);
  }
}

function db(): mysqli {
  static $conn = null;

  if ($conn instanceof mysqli) {
    return $conn;
  }

  $conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

  // إذا القاعدة مو موجودة (1049) أو صار خطأ اتصال عام
  if ($conn->connect_errno) {
    if ($conn->connect_errno === 1049) {
      $conn = _bootstrap_database();
    } else {
      throw new RuntimeException("خطأ الاتصال بقاعدة البيانات: " . $conn->connect_error);
    }
  }

  $conn->set_charset('utf8mb4');
  _ensure_schema($conn);

  return $conn;
}

function json_out(array $data, int $code = 200): void {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
  header('Pragma: no-cache');
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

function read_json_body(): array {
  $raw = file_get_contents('php://input');
  if ($raw === false || trim($raw) === '') {
    return [];
  }
  $decoded = json_decode($raw, true);
  return is_array($decoded) ? $decoded : [];
}

function password_hash_safe(string $password): string {
  return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

function password_verify_safe(string $password, ?string $hash): bool {
  if (!$hash) return false;
  return password_verify($password, $hash);
}
