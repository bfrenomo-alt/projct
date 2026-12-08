<?php
/**
 * تهيئة عامة للتطبيق (اختياري)
 *
 * ملاحظة: نظامك يعتمد أساساً على sql/init.sql لإنشاء الجداول.
 * هذا الملف فقط يضبط التوقيت/اللغة ويحمّل ملفات الإعداد.
 */

setlocale(LC_ALL, 'ar_IQ.UTF-8');
date_default_timezone_set('Asia/Baghdad');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
