<?php
// إعدادات قاعدة البيانات والجلسة

session_start();

/*
SQL — شغّله مرة وحدة في phpMyAdmin:
CREATE DATABASE IF NOT EXISTS php_course;
USE php_course;
CREATE TABLE IF NOT EXISTS tasks (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user       VARCHAR(100) NOT NULL,
    title      VARCHAR(200) NOT NULL,
    done       TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
*/

function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=php_course;charset=utf8mb4", "root", "", [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die("<div style='color:red;padding:20px;font-family:Arial'>
                خطأ: تأكد إن XAMPP شغّال وقاعدة البيانات php_course موجودة
            </div>");
        }
    }
    return $pdo;
}
