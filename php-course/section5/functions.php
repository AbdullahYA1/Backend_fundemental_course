<?php
// القسم 5 — دوال المصادقة مع قاعدة البيانات
require_once 'config.php';

function register(string $username, string $password): string {
    $stmt = get_db()->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        return 'اسم المستخدم مأخوذ، اختر اسماً آخر';
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    get_db()->prepare("INSERT INTO users (username, password) VALUES (?, ?)")
            ->execute([$username, $hashed]);

    return ''; // نجح التسجيل
}

function login(string $username, string $password): bool {
    $stmt = get_db()->prepare("SELECT password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $row = $stmt->fetch();

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['user'] = $username;
        return true;
    }
    return false;
}

function logout(): void {
    session_destroy();
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function get_user(): ?string {
    return $_SESSION['user'] ?? null;
}
