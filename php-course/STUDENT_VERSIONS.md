# نسخ الطلاب

هذي المجلدات نسخ تدريبية مبسّطة من مشاريع الكورس المكتملة.
ملفات الصفحة، والـ CSS، وكود الإقلاع (bootstrap)، وكود الاتصال بقاعدة البيانات، والإعدادات كلها جاهزة مسبقاً.
الطلاب فقط يكتبون محتوى الدوال في الملفات المذكورة أدناه.

## القسم 3 - النماذج والتحقق من البيانات

افتح: `section3-student/form.php`

نفّذ:

- `section3-student/src/validation_functions.php`
  - `clean_contact_input()`
  - `validate_contact_form()`

إعدادات فقط:

- `section3-student/src/config.php`

## القسم 4 - عمليات CRUD مع MySQL

افتح: `section4-student/address_book.php`

نفّذ:

- `section4-student/src/contact_functions.php`
  - `create_contact()`
  - `get_all_contacts()`
  - `get_contact()`
  - `update_contact()`
  - `delete_contact()`
  - `get_stats()`

إعدادات فقط:

- `section4-student/src/config.php`

## القسم 5 - الجلسات وتسجيل الدخول

افتح: `section5-student/auth.php`

نفّذ:

- `section5-student/src/auth_functions.php`
  - `register_user()`
  - `login_user()`
  - `logout_user()`
  - `is_logged_in()`
  - `require_login()`
  - `require_admin()`
  - `current_user()`

إعدادات فقط:

- `section5-student/src/config.php`

## القسم 7 - المشروع النهائي

افتح: `section7-final-student/task_manager.php`

نفّذ:

- `section7-final-student/src/auth.php`
  - `auth()`
  - `require_auth()`
  - `handle_auth_action()`

- `section7-final-student/src/tasks.php`
  - `handle_tasks_action()`

إعدادات فقط:

- `section7-final-student/src/config.php`

## مسار التدريس

استخدم المجلدات المكتملة كمرجع للمدرّب:

- `section3`
- `section4`
- `section5`
- `section7-final`

استخدم مجلدات `*-student` في الحصة. هذي المجلدات تفصل كود الإعداد عن منطق العمل (Business Logic) عشان الطالب يتمرّن على فكرة واحدة في كل مرة.
