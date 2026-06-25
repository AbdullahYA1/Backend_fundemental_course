<?php
// إعدادات قاعدة البيانات + الجلسة لمشروع مدير المهام

// ===== SQL لإنشاء الجداول (شغّلها مرة وحدة في phpMyAdmin) =====
/*
CREATE DATABASE IF NOT EXISTS task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE task_manager;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tasks (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    title       VARCHAR(200) NOT NULL,
    description TEXT,
    status      ENUM('pending','in_progress','done') DEFAULT 'pending',
    priority    ENUM('low','medium','high') DEFAULT 'medium',
    due_date    DATE,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
*/

define('DB_DSN',  "mysql:host=localhost;dbname=task_manager;charset=utf8mb4");
define('DB_USER', 'root');
define('DB_PASS', '');

ini_set('session.cookie_httponly', 1);
session_start();

function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        try {
            $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("<div style='color:red;padding:20px;font-family:sans-serif'>
                <h2>خطأ في الاتصال بقاعدة البيانات</h2><p>" . $e->getMessage() . "</p>
                <p>تأكد إن XAMPP شغّال وقاعدة البيانات task_manager موجودة</p>
            </div>");
        }
    }
    return $pdo;
}
