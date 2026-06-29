# كورس PHP Backend

المجلدات العادية هي نسخ المدرّب المكتملة. مجلدات `*-student` يفتحها الطلاب في الحصة ويكملون الدوال الناقصة.

## هيكل المجلدات

```
php-course/
├── section1/
│   ├── lesson1_hello_world.php
│   ├── lesson2_variables.php
│   ├── lesson3_conditions.php
│   ├── lesson4_loops_functions.php
│   └── lesson5_project_greeting.php
├── section2/
│   ├── lesson1_http_request.php
│   └── lesson2_setup_check.php
├── section3/
│   ├── form.php
│   └── functions.php
├── section3-student/
│   ├── form.php
│   └── src/
│       └── validation_functions.php
├── section4/
│   ├── address_book.php
│   ├── config.php
│   └── functions.php
├── section4-student/
│   ├── address_book.php
│   └── src/
│       ├── config.php
│       └── contact_functions.php
├── section5/
│   ├── auth.php
│   ├── config.php
│   └── functions.php
├── section5-student/
│   ├── auth.php
│   └── src/
│       └── auth_functions.php
├── section6/
│   └── api.php
├── section7-final/
│   ├── config.php
│   ├── functions.php
│   └── task_manager.php
└── section7-final-student/
    ├── task_manager.php
    └── src/
        ├── config.php
        └── tasks.php
```

## كيف تشغّل المشروع

1. ثبّت XAMPP.
2. شغّل Apache و MySQL من XAMPP Control Panel.
3. انسخ مجلد `php-course` إلى `C:\xampp\htdocs\php-course\`
4. افتح phpMyAdmin على `http://localhost/phpmyadmin`
5. شغّل SQL أدناه قبل تجربة الأقسام 4 و 7.

## إعداد قاعدة البيانات

قاعدة بيانات واحدة فقط لكل الأقسام:

```sql
CREATE DATABASE IF NOT EXISTS php_course;
USE php_course;

CREATE TABLE IF NOT EXISTS notes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    note       TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tasks (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user       VARCHAR(100) NOT NULL,
    title      VARCHAR(200) NOT NULL,
    done       TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## روابط محلية

### نسخ المدرّب

| القسم | الرابط |
| --- | --- |
| القسم 1 — Hello World | `http://localhost/php-course/section1/lesson1_hello_world.php` |
| القسم 1 — المتغيرات | `http://localhost/php-course/section1/lesson2_variables.php` |
| القسم 1 — الشروط | `http://localhost/php-course/section1/lesson3_conditions.php` |
| القسم 1 — الحلقات والدوال | `http://localhost/php-course/section1/lesson4_loops_functions.php` |
| القسم 1 — مشروع الترحيب | `http://localhost/php-course/section1/lesson5_project_greeting.php` |
| القسم 2 — HTTP Request | `http://localhost/php-course/section2/lesson1_http_request.php` |
| القسم 2 — فحص الإعداد | `http://localhost/php-course/section2/lesson2_setup_check.php` |
| القسم 3 — نموذج التواصل | `http://localhost/php-course/section3/form.php` |
| القسم 4 — الملاحظات | `http://localhost/php-course/section4/address_book.php` |
| القسم 5 — الجلسات | `http://localhost/php-course/section5/auth.php` |
| القسم 6 — API | `http://localhost/php-course/section6/api.php` |
| القسم 7 — قائمة المهام | `http://localhost/php-course/section7-final/task_manager.php` |

### نسخ الطلاب

| القسم | الرابط |
| --- | --- |
| القسم 3 | `http://localhost/php-course/section3-student/form.php` |
| القسم 4 | `http://localhost/php-course/section4-student/address_book.php` |
| القسم 5 | `http://localhost/php-course/section5-student/auth.php` |
| القسم 7 | `http://localhost/php-course/section7-final-student/task_manager.php` |

## القسم 6 — API

اختبر بـ Thunder Client أو Postman:

```
GET  http://localhost/php-course/section6/api.php
POST http://localhost/php-course/section6/api.php
```

مثال body لـ POST:

```json
{ "title": "مهمة جديدة" }
```
