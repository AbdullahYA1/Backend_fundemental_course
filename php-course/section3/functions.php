<?php
// منطق فورم التواصل: تنظيف البيانات والتحقق منها
// هذا الملف ما يطبع أي HTML — فقط دوال PHP

function clean_contact_input(array $data): array {
    return [
        'name'    => htmlspecialchars(strip_tags(trim($data['name']    ?? ''))),
        'email'   => filter_var(trim($data['email'] ?? ''), FILTER_SANITIZE_EMAIL),
        'phone'   => preg_replace('/[^0-9+\-\s]/', '', $data['phone'] ?? ''),
        'message' => htmlspecialchars(strip_tags(trim($data['message'] ?? ''))),
        'subject' => htmlspecialchars(strip_tags(trim($data['subject'] ?? ''))),
    ];
}

function validate_contact_form(array $data): array {
    $errors = [];

    if (empty($data['name'])) {
        $errors['name'] = 'الاسم مطلوب';
    } elseif (mb_strlen($data['name'], 'UTF-8') < 2) {
        $errors['name'] = 'الاسم قصير جداً (2 أحرف على الأقل)';
    } elseif (mb_strlen($data['name'], 'UTF-8') > 50) {
        $errors['name'] = 'الاسم طويل جداً (50 حرف كحد أقصى)';
    }

    if (empty($data['email'])) {
        $errors['email'] = 'البريد الإلكتروني مطلوب';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'البريد الإلكتروني غير صحيح';
    }

    if (!empty($data['phone']) && !preg_match('/^(05\d{8}|\+9665\d{8})$/', $data['phone'])) {
        $errors['phone'] = 'رقم الجوال غير صحيح (مثال: 0512345678)';
    }

    if (empty($data['subject'])) {
        $errors['subject'] = 'الموضوع مطلوب';
    }

    if (empty($data['message'])) {
        $errors['message'] = 'الرسالة مطلوبة';
    } elseif (mb_strlen($data['message'], 'UTF-8') < 10) {
        $errors['message'] = 'الرسالة قصيرة جداً (10 أحرف على الأقل)';
    } elseif (mb_strlen($data['message'], 'UTF-8') > 1000) {
        $errors['message'] = 'الرسالة طويلة جداً (1000 حرف كحد أقصى)';
    }

    return $errors;
}
