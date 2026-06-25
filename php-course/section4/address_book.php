<?php
// القسم 4 — قواعد البيانات MySQL: PDO, CRUD, SQL Injection Prevention
// الملف موزّع: config.php (الاتصال) + functions.php (CRUD) + style.css (التصميم) + هذا الملف (الصفحة)

require_once 'functions.php';

$message   = '';
$edit_data = null;
$search    = htmlspecialchars($_GET['search'] ?? '');
$sort      = htmlspecialchars($_GET['sort']   ?? 'name');

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    if (delete_contact((int) $_GET['delete'])) {
        $message = "تم حذف جهة التواصل بنجاح";
    }
}

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_data = get_contact((int) $_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars(trim($_POST['name']  ?? ''));
    $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $email   = trim($_POST['email'] ?? '') ?: null;
    $city    = htmlspecialchars(trim($_POST['city']  ?? '')) ?: null;
    $notes   = htmlspecialchars(trim($_POST['notes'] ?? '')) ?: null;
    $edit_id = (int) ($_POST['edit_id'] ?? 0);

    if (!empty($name) && !empty($phone)) {
        if ($edit_id > 0) {
            update_contact($edit_id, $name, $phone, $email, $city, $notes);
            $message = "تم تحديث جهة التواصل بنجاح";
        } else {
            create_contact($name, $phone, $email, $city, $notes);
            $message = "تم إضافة جهة التواصل بنجاح";
        }
        $edit_data = null;
    } else {
        $message = "خطأ: الاسم والجوال مطلوبان";
    }
}

try {
    $contacts = get_all_contacts($sort, $search);
    $stats    = get_stats();
    $db_error = false;
} catch (Exception $e) {
    $contacts = [];
    $stats    = ['total' => 0, 'cities' => []];
    $db_error = true;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دفتر العناوين</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
    <h1>دفتر العناوين</h1>
    <span style="font-size:13px;opacity:0.8">مشروع القسم 4 — PHP + MySQL</span>
</div>

<div class="container">

    <?php if ($db_error): ?>
        <div class="db-error">
            <h2>تعذّر الاتصال بقاعدة البيانات</h2>
            <p>تأكد من:</p>
            <ol style="text-align:right;display:inline-block;margin-top:12px;">
                <li>XAMPP شغّال (Apache + MySQL خضر)</li>
                <li>إنك أنشأت قاعدة البيانات php_course</li>
                <li>إنك نفّذت سكريبت SQL لإنشاء جدول contacts</li>
            </ol>
        </div>
    <?php endif; ?>

    <div class="stats">
        <div class="stat-card">
            <div class="num"><?= $stats['total'] ?></div>
            <div class="label">إجمالي جهات التواصل</div>
        </div>
        <?php foreach (array_slice($stats['cities'], 0, 3) as $city): ?>
            <div class="stat-card">
                <div class="num"><?= $city['count'] ?></div>
                <div class="label"><?= htmlspecialchars($city['city']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($message): ?>
        <div class="message <?= str_contains($message, 'خطأ') ? 'error' : '' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <div class="grid">

        <div class="card">
            <h2><?= $edit_data ? 'تعديل جهة التواصل' : 'إضافة جهة تواصل' ?></h2>
            <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="edit_id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>الاسم *</label>
                    <input type="text" name="name" required
                           value="<?= htmlspecialchars($edit_data['name'] ?? '') ?>"
                           placeholder="الاسم الكامل">
                </div>
                <div class="form-group">
                    <label>رقم الجوال *</label>
                    <input type="text" name="phone" required
                           value="<?= htmlspecialchars($edit_data['phone'] ?? '') ?>"
                           placeholder="مثال: 0512345678">
                </div>
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($edit_data['email'] ?? '') ?>"
                           placeholder="اختياري">
                </div>
                <div class="form-group">
                    <label>المدينة</label>
                    <input type="text" name="city"
                           value="<?= htmlspecialchars($edit_data['city'] ?? '') ?>"
                           placeholder="مثال: الرياض">
                </div>
                <div class="form-group">
                    <label>ملاحظات</label>
                    <textarea name="notes" rows="3" placeholder="ملاحظات اختيارية..."><?= htmlspecialchars($edit_data['notes'] ?? '') ?></textarea>
                </div>

                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-primary">
                        <?= $edit_data ? 'حفظ التعديلات' : 'إضافة' ?>
                    </button>
                    <?php if ($edit_data): ?>
                        <a href="?" class="btn btn-cancel">إلغاء</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>قائمة جهات التواصل</h2>

            <form method="GET" class="search-bar">
                <input type="text" name="search" value="<?= $search ?>" placeholder="بحث بالاسم أو الجوال أو الإيميل...">
                <input type="hidden" name="sort" value="<?= $sort ?>">
                <button type="submit" class="btn">بحث</button>
                <?php if ($search): ?>
                    <a href="?" class="btn btn-cancel">مسح</a>
                <?php endif; ?>
            </form>

            <?php if (empty($contacts)): ?>
                <p style="text-align:center;color:#999;padding:32px;">
                    <?= $search ? "لا توجد نتائج لـ \"$search\"" : "لا توجد جهات تواصل بعد، أضف واحدة!" ?>
                </p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>الجوال</th>
                            <th>المدينة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contacts as $contact): ?>
                            <tr>
                                <td>
                                    <b><?= htmlspecialchars($contact['name']) ?></b>
                                    <?php if ($contact['email']): ?>
                                        <br><small style="color:#888"><?= htmlspecialchars($contact['email']) ?></small>
                                    <?php endif; ?>
                                    <?php if ($contact['notes']): ?>
                                        <br><small style="color:#aaa"><?= htmlspecialchars(mb_substr($contact['notes'], 0, 30, 'UTF-8')) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($contact['phone']) ?></td>
                                <td>
                                    <?php if ($contact['city']): ?>
                                        <span class="badge"><?= htmlspecialchars($contact['city']) ?></span>
                                    <?php else: ?>
                                        <span style="color:#ccc">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="?edit=<?= $contact['id'] ?>" class="btn btn-edit">تعديل</a>
                                        <a href="?delete=<?= $contact['id'] ?>"
                                           class="btn btn-danger"
                                           onclick="return confirm('هل أنت متأكد من حذف <?= htmlspecialchars($contact['name']) ?>؟')">حذف</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p style="font-size:12px;color:#999;margin-top:12px;">
                    عدد النتائج: <?= count($contacts) ?>
                    <?php if ($search): ?> (نتائج البحث عن "<?= $search ?>")<?php endif; ?>
                </p>
            <?php endif; ?>
        </div>

    </div>
</div>
</body>
</html>
