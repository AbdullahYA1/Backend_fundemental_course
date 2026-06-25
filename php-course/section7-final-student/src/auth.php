<?php

function auth(): ?array
{
    // TODO: رجّع مصفوفة المستخدم المسجّل دخوله من الجلسة، أو null للزوار.
    //
    // الشكل المتوقع:
    // ['id' => 1, 'name' => 'Student', 'email' => 'student@example.com', 'role' => 'user']
    return null;
}

function require_auth(): void
{
    // TODO: حوّل الزوار (غير المسجّلين) إلى ?action=login وأوقف تنفيذ السكريبت.
}

function handle_auth_action(PDO $pdo, string $action): void
{
    // TODO: عالج إجراءات login و logout و register.
    //
    // logout:
    // - دمّر الجلسة
    // - حوّل إلى ?action=login&msg=out
    //
    // login POST:
    // - اقرأ الإيميل وكلمة السر
    // - ابحث عن المستخدم بالإيميل
    // - تحقق من كلمة السر
    // - أعد توليد رقم الجلسة (session id)
    // - خزّن user_id و user في $_SESSION
    // - استخدم flash() لرسالة النجاح أو الخطأ
    //
    // register POST:
    // - تحقق من الاسم والإيميل وكلمة السر وتأكيدها
    // - رفض الإيميلات المكرّرة
    // - شفّر كلمة السر
    // - أضف المستخدم في قاعدة البيانات
    // - استخدم flash() لرسالة النجاح أو الأخطاء
}
