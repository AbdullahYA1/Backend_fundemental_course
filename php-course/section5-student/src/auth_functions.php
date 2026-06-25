<?php

function register_user(PDO $pdo, string $name, string $email, string $password): array
{
    // TODO: أنشئ مستخدم جديد.
    //
    // المطلوب:
    // - رفض الإيميلات المكرّرة
    // - تشفير كلمة السر بـ password_hash()
    // - رجّع ['success' => true, 'id' => الرقم الجديد] عند النجاح
    // - رجّع ['success' => false, 'error' => رسالة الخطأ] عند الفشل
    return ['success' => false, 'error' => 'دالة register_user() لسه ما اتنفذت.'];
}

function login_user(PDO $pdo, string $email, string $password): array
{
    // TODO: سجّل دخول المستخدم.
    //
    // المطلوب:
    // - ابحث عن المستخدم بالإيميل
    // - تحقق من كلمة السر بـ password_verify()
    // - استدعِ session_regenerate_id(true)
    // - خزّن user_id و user_name و user_email و user_role و logged_in في $_SESSION
    return ['success' => false, 'error' => 'دالة login_user() لسه ما اتنفذت.'];
}

function logout_user(): void
{
    // TODO: فضّي بيانات الجلسة، احذف كوكي الجلسة، ودمّر الجلسة.
}

function is_logged_in(): bool
{
    // TODO: رجّع true فقط إذا الجلسة الحالية مسجّلة دخول.
    return false;
}

function require_login(string $redirect = '?page=login'): void
{
    // TODO: حوّل الزوار (غير المسجّلين) إلى $redirect وأوقف تنفيذ السكريبت.
}

function require_admin(): void
{
    // TODO: تحقق من تسجيل الدخول أولاً، ثم اسمح فقط للمستخدمين بدور admin.
    // استخدم HTTP 403 للمستخدمين غير المشرفين.
}

function current_user(): ?array
{
    // TODO: رجّع المستخدم الحالي من $_SESSION، أو null للزوار.
    return null;
}
