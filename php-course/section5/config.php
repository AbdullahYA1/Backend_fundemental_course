<?php
// إعدادات الجلسة + الاتصال بقاعدة البيانات

// ===== SQL لإنشاء جدول المستخدمين =====
/*
USE php_course;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
*/

ini_set('session.cookie_httponly', 1); // الجافاسكريبت ما تقدر تقرأ الكوكيز
ini_set('session.use_strict_mode', 1); // حماية إضافية
session_start(); // لازم تكون أول شي قبل أي إخراج

function get_auth_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=localhost;dbname=php_course;charset=utf8mb4",
                "root", "",
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die("فشل الاتصال: " . $e->getMessage());
        }
    }
    return $pdo;
}
