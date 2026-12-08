<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

// إنهاء الجلسة
logout();

// التوجيه للبوابة الأساسية الجديدة
json_out([
    'ok' => true,
    'redirect' => '../main_entry.html'
]);