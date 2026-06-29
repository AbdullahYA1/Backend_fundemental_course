<?php
// القسم 3 — دوال التحقق من النموذج

function validate_form(array $data): string {
    $name    = trim($data['name']    ?? '');
    $message = trim($data['message'] ?? '');

    if (empty($name))    return 'الاسم مطلوب';
    if (empty($message)) return 'الرسالة مطلوبة';

    return ''; // فارغ = لا يوجد خطأ
}

function clean(string $value): string {
    return htmlspecialchars(trim($value));
}
