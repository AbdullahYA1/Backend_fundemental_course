<?php
// القسم 4 — الاتصال بقاعدة البيانات

/*
SQL — شغّله مرة وحدة في phpMyAdmin:
CREATE DATABASE IF NOT EXISTS php_course;
USE php_course;
CREATE TABLE IF NOT EXISTS notes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    note       TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
*/

function get_db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=php_course;charset=utf8mb4", "root", "", [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die("<p style='color:red'>خطأ: تأكد إن XAMPP شغّال وقاعدة البيانات php_course موجودة</p>");
        }
    }
    return $pdo;
}
