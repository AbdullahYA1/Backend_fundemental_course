# تدريبات الطلاب

كل قسم فيه ملف واحد أو اثنين للطالب يكمّلهم. الصفحة جاهزة — فقط الدوال الناقصة هي المطلوبة.

---

## القسم 3 — التحقق من النموذج

افتح: `section3-student/form.php`

نفّذ دالة واحدة في `section3-student/src/validation_functions.php`:

```
validate_form(array $data): string
```

- إذا name فارغ → رجّع 'الاسم مطلوب'
- إذا message فارغ → رجّع 'الرسالة مطلوبة'
- إذا كل شيء صح → رجّع ''

---

## القسم 4 — قاعدة البيانات

افتح: `section4-student/address_book.php`

نفّذ ثلاث دوال في `section4-student/src/contact_functions.php`:

```
get_notes(): array
add_note(string $name, string $note): void
delete_note(int $id): void
```

الاتصال بقاعدة البيانات جاهز في `src/config.php` — استخدم `get_db()`.

---

## القسم 5 — تسجيل الدخول مع قاعدة البيانات

افتح: `section5-student/auth.php`

نفّذ خمس دوال في `section5-student/src/auth_functions.php`:

```
register(string $username, string $password): string
login(string $username, string $password): bool
logout(): void
is_logged_in(): bool
get_user(): ?string
```

الاتصال بقاعدة البيانات جاهز في `src/config.php` — استخدم `get_db()`.

كلمة السر تُشفّر بـ `password_hash()` وتُتحقق بـ `password_verify()`.

---

## القسم 7 — المشروع النهائي

افتح: `section7-final-student/task_manager.php`

نفّذ أربع دوال في `section7-final-student/src/tasks.php`:

```
get_tasks(string $user): array
add_task(string $user, string $title): void
toggle_task(int $id, string $user): void
delete_task(int $id, string $user): void
```

الاتصال بقاعدة البيانات وبدء الجلسة جاهزان في `src/config.php` — استخدم `db()`.

---

## مرجع المدرّب

| القسم | المجلد المكتمل |
| --- | --- |
| 3 | `section3/` |
| 4 | `section4/` |
| 5 | `section5/` |
| 7 | `section7-final/` |
