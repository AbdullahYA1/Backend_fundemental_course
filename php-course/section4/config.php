<?php
// إعدادات قاعدة البيانات + دالة الاتصال (PDO)
// في مشروع حقيقي هذا الملف يكون أول شيء يتحمّل

define('DB_HOST', 'localhost');
define('DB_NAME', 'php_course');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ===== SQL لإنشاء قاعدة البيانات والجدول (نفّذه مرة واحدة في phpMyAdmin) =====
/*
CREATE DATABASE IF NOT EXISTS php_course
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE php_course;

CREATE TABLE IF NOT EXISTS contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    phone      VARCHAR(20)   NOT NULL,
    email      VARCHAR(150)  UNIQUE,
    city       VARCHAR(50),
    notes      TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
*/

function get_db(): PDO {
    static $pdo = null; // اتصال واحد طول الجلسة

    if ($pdo === null) {
        try {
            $dsn     = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("<div style='color:red;padding:20px;'>
                فشل الاتصال بقاعدة البيانات<br>
                تأكد إن XAMPP شغّال وقاعدة البيانات موجودة<br>
                <small>" . $e->getMessage() . "</small>
            </div>");
        }
    }

    return $pdo;
}
