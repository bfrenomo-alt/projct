<?php
declare(strict_types=1);

/**
 * auth_me.php
 * - يوفر دوال التحقق من الجلسة
 * - وإذا تم فتحه مباشرة يرجّع JSON بالمستخدم الحالي
 */

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function auth_user(): ?array {
    if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
        return $_SESSION['user'];
    }

    $role = $_SESSION['role'] ?? null;

    if (!empty($_SESSION['admin_id'])) {
        return [
            'id' => (int)$_SESSION['admin_id'],
            'role' => $role ?: 'admin',
            'name' => $_SESSION['admin_name'] ?? ($_SESSION['name'] ?? 'مدير النظام'),
            'admin_id' => (int)$_SESSION['admin_id'],
        ];
    }

    if (!empty($_SESSION['analyst_id'])) {
        return [
            'id' => (int)$_SESSION['analyst_id'],
            'role' => $role ?: 'analyst',
            'name' => $_SESSION['analyst_name'] ?? ($_SESSION['name'] ?? 'محلل'),
            'analyst_id' => (int)$_SESSION['analyst_id'],
        ];
    }

    if (!empty($_SESSION['id']) && !empty($_SESSION['role'])) {
        return [
            'id' => (int)$_SESSION['id'],
            'role' => (string)$_SESSION['role'],
            'name' => $_SESSION['name'] ?? '',
            'admin_id' => isset($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : null,
            'analyst_id' => isset($_SESSION['analyst_id']) ? (int)$_SESSION['analyst_id'] : null,
        ];
    }

    return null;
}

function require_login(array $allowed_roles = []): array {
    $u = auth_user();

    if (!$u) {
        json_out([
            'ok' => false,
            'msg' => 'غير مصرح - تسجيل الدخول مطلوب'
        ], 401);
    }

    if ($allowed_roles) {
        $role = (string)($u['role'] ?? '');
        if (!in_array($role, $allowed_roles, true)) {
            json_out([
                'ok' => false,
                'msg' => 'ممنوع - صلاحيات غير كافية'
            ], 403);
        }
    }

    return $u;
}

function logout(): void {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'] ?? '/',
            $params['domain'] ?? '',
            (bool)($params['secure'] ?? false),
            (bool)($params['httponly'] ?? true)
        );
    }

    @session_destroy();
}

/**
 * إذا انفتح الملف مباشرة من المتصفح
 * يرجّع بيانات المستخدم الحالي
 */
if (basename((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) {
    header('Content-Type: application/json; charset=utf-8');

    $user = auth_user();

    if (!$user) {
        json_out([
            'ok' => false,
            'msg' => 'غير مصرح - تسجيل الدخول مطلوب'
        ], 401);
    }

    json_out([
        'ok' => true,
        'user' => $user
    ]);
}