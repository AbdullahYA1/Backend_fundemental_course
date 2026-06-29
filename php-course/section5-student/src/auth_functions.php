<?php
// القسم 5 — TODO: نفّذ دوال المصادقة مع قاعدة البيانات
require_once __DIR__ . '/config.php';

function register(string $username, string $password): string
{
    $db = get_db(); // استخدم $db مع $username و $password أدناه

    // المطلوب:
    // 1. تحقق إن $username مو موجود في جدول users
    //    (Prepared Statement: SELECT id FROM users WHERE username = ?)
    // 2. إذا موجود → رجّع 'اسم المستخدم مأخوذ، اختر اسماً آخر'
    // 3. شفّر كلمة السر: password_hash($password, PASSWORD_DEFAULT)
    // 4. احفظ في قاعدة البيانات: INSERT INTO users (username, password) VALUES (?, ?)
    // 5. رجّع '' عند النجاح

    return '';
}

function login(string $username, string $password): bool
{
    $db = get_db(); // استخدم $db مع $username و $password أدناه

    // المطلوب:
    // 1. ابحث عن المستخدم: SELECT password FROM users WHERE username = ?
    // 2. تحقق من كلمة السر: password_verify($password, $row['password'])
    // 3. إذا صح: احفظ $_SESSION['user'] = $username ورجّع true
    // 4. إذا غلط: رجّع false

    return false;
}

function logout(): void
{
    // المطلوب: دمّر الجلسة بـ session_destroy()
}

function is_logged_in(): bool
{
    // المطلوب: رجّع true إذا $_SESSION['user'] موجود
    return false;
}

function get_user(): ?string
{
    // المطلوب: رجّع اسم المستخدم من الجلسة، أو null إذا مو مسجّل
    return null;
}
