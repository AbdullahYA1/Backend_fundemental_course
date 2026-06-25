# كورس PHP Backend

هذا المستودع يحتوي على مشاريع المدرّب الكاملة، والنسخ التدريبية المبسّطة للطلاب.

المجلدات المكتملة تُستخدم كمرجع للمدرّب. مجلدات `*-student` هي النسخ اللي يفتحها الطلاب في الحصة ويكملونها بتنفيذ محتوى الدوال المطلوبة.

## هيكل المجلدات

```text
php-course/
├── section1/
│   ├── lesson1_hello_world.php
│   ├── lesson2_http_request.php
│   ├── lesson3_setup_check.php
│   └── lesson4_project_greeting.php
├── section2/
│   ├── lesson1_variables.php
│   ├── lesson2_conditions.php
│   └── lesson3_5_loops_functions_arrays.php
├── section3/
│   ├── form.php
│   ├── functions.php
│   └── style.css
├── section3-student/
│   ├── form.php
│   ├── style.css
│   └── src/
│       ├── config.php
│       ├── helpers.php
│       └── validation_functions.php
├── section4/
│   ├── address_book.php
│   ├── config.php
│   ├── functions.php
│   └── style.css
├── section4-student/
│   ├── address_book.php
│   ├── style.css
│   └── src/
│       ├── config.php
│       ├── database.php
│       ├── helpers.php
│       └── contact_functions.php
├── section5/
│   ├── auth.php
│   ├── config.php
│   ├── functions.php
│   └── style.css
├── section5-student/
│   ├── auth.php
│   ├── style.css
│   └── src/
│       ├── config.php
│       ├── bootstrap.php
│       └── auth_functions.php
├── section6/
│   └── api.php
├── section7-final/
│   ├── config.php
│   ├── functions.php
│   ├── style.css
│   └── task_manager.php
├── section7-final-student/
│   ├── task_manager.php
│   ├── style.css
│   └── src/
│       ├── config.php
│       ├── bootstrap.php
│       ├── auth.php
│       ├── tasks.php
│       └── api.php
└── STUDENT_VERSIONS.md
```

## ملفات تدريب الطلاب

### القسم 3 - النماذج والتحقق من البيانات

افتح:

- `section3-student/form.php`

نفّذ:

- `section3-student/src/validation_functions.php`
  - `clean_contact_input()`
  - `validate_contact_form()`

إعدادات فقط (لا تحتاج تعديل):

- `section3-student/src/config.php`

### القسم 4 - عمليات CRUD مع MySQL

افتح:

- `section4-student/address_book.php`

نفّذ:

- `section4-student/src/contact_functions.php`
  - `create_contact()`
  - `get_all_contacts()`
  - `get_contact()`
  - `update_contact()`
  - `delete_contact()`
  - `get_stats()`

إعدادات فقط (لا تحتاج تعديل):

- `section4-student/src/config.php`

### القسم 5 - الجلسات وتسجيل الدخول

افتح:

- `section5-student/auth.php`

نفّذ:

- `section5-student/src/auth_functions.php`
  - `register_user()`
  - `login_user()`
  - `logout_user()`
  - `is_logged_in()`
  - `require_login()`
  - `require_admin()`
  - `current_user()`

إعدادات فقط (لا تحتاج تعديل):

- `section5-student/src/config.php`

### القسم 7 - المشروع النهائي

افتح:

- `section7-final-student/task_manager.php`

نفّذ:

- `section7-final-student/src/auth.php`
  - `auth()`
  - `require_auth()`
  - `handle_auth_action()`

- `section7-final-student/src/tasks.php`
  - `handle_tasks_action()`

إعدادات فقط (لا تحتاج تعديل):

- `section7-final-student/src/config.php`

## كيف تشغّل المشروع

1. ثبّت XAMPP.
2. شغّل Apache و MySQL من XAMPP Control Panel.
3. انسخ مجلد `php-course` إلى:
   - Windows: `C:\xampp\htdocs\php-course\`
   - macOS: `/Applications/XAMPP/htdocs/php-course/`
4. افتح phpMyAdmin:
   - `http://localhost/phpmyadmin`
5. شغّل أوامر SQL أدناه قبل فتح القسم 4 أو 5 أو 6 أو 7.

## إعداد قاعدة البيانات

### قاعدة بيانات الكورس

استخدم هذي القاعدة للأقسام 4 و5 و6.

```sql
CREATE DATABASE IF NOT EXISTS php_course
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE php_course;

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) UNIQUE,
    city VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    status ENUM('pending','in_progress','done') DEFAULT 'pending',
    priority ENUM('low','medium','high') DEFAULT 'medium',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### قاعدة بيانات المشروع النهائي

استخدم هذي القاعدة لـ `section7-final` و`section7-final-student`.

```sql
CREATE DATABASE IF NOT EXISTS task_manager
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE task_manager;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    status ENUM('pending','in_progress','done') DEFAULT 'pending',
    priority ENUM('low','medium','high') DEFAULT 'medium',
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## روابط محلية

نسخ المدرّب المكتملة:

| القسم | الرابط |
| --- | --- |
| القسم 1 - Hello World | `http://localhost/php-course/section1/lesson1_hello_world.php` |
| القسم 1 - معلومات HTTP | `http://localhost/php-course/section1/lesson2_http_request.php` |
| القسم 1 - فحص الإعداد | `http://localhost/php-course/section1/lesson3_setup_check.php` |
| القسم 1 - مشروع الترحيب | `http://localhost/php-course/section1/lesson4_project_greeting.php` |
| القسم 2 - المتغيرات | `http://localhost/php-course/section2/lesson1_variables.php` |
| القسم 2 - الشروط | `http://localhost/php-course/section2/lesson2_conditions.php` |
| القسم 2 - الحلقات والدوال والمصفوفات | `http://localhost/php-course/section2/lesson3_5_loops_functions_arrays.php` |
| القسم 3 - نموذج التواصل | `http://localhost/php-course/section3/form.php` |
| القسم 4 - دفتر العناوين | `http://localhost/php-course/section4/address_book.php` |
| القسم 5 - تطبيق تسجيل الدخول | `http://localhost/php-course/section5/auth.php` |
| القسم 6 - API | `http://localhost/php-course/section6/api.php?endpoint=health` |
| القسم 7 - مدير المهام النهائي | `http://localhost/php-course/section7-final/task_manager.php` |

نسخ تدريب الطلاب:

| القسم | الرابط |
| --- | --- |
| القسم 3 (تطبيق الطالب) | `http://localhost/php-course/section3-student/form.php` |
| القسم 4 (تطبيق الطالب) | `http://localhost/php-course/section4-student/address_book.php` |
| القسم 5 (تطبيق الطالب) | `http://localhost/php-course/section5-student/auth.php` |
| القسم 7 (تطبيق الطالب) | `http://localhost/php-course/section7-final-student/task_manager.php` |

## أمثلة API القسم 6

استخدم Thunder Client أو Postman أو أي أداة API أخرى.

```text
GET    http://localhost/php-course/section6/api.php?endpoint=health
GET    http://localhost/php-course/section6/api.php?endpoint=tasks
GET    http://localhost/php-course/section6/api.php?endpoint=tasks&id=1
GET    http://localhost/php-course/section6/api.php?endpoint=stats
GET    http://localhost/php-course/section6/api.php?endpoint=tasks&status=pending
GET    http://localhost/php-course/section6/api.php?endpoint=tasks&search=PHP

POST   http://localhost/php-course/section6/api.php?endpoint=tasks
PUT    http://localhost/php-course/section6/api.php?endpoint=tasks&id=1
DELETE http://localhost/php-course/section6/api.php?endpoint=tasks&id=1
```

مثال على body بصيغة JSON:

```json
{
  "title": "مهمة جديدة",
  "description": "وصف المهمة",
  "priority": "high",
  "status": "pending"
}
```

## ملاحظات

- الكود تعليمي ومبسّط بشكل مقصود.
- شغّل أوامر SQL قبل تجربة الأقسام المرتبطة بقاعدة البيانات.
- نسخ الطلاب ممكن تظهر بسلوك غير مكتمل لحد ما يكمّل الطالب الدوال المطلوبة (TODO).
- يُفضّل استخدام PHP 8.x.
