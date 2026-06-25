<?php

require_once __DIR__ . '/src/database.php';
require_once __DIR__ . '/src/helpers.php';
require_once __DIR__ . '/src/contact_functions.php';

$config = require __DIR__ . '/src/config.php';

$message = '';
$editData = null;
$search = trim($_GET['search'] ?? '');
$sort = trim($_GET['sort'] ?? 'name');

try {
    $pdo = get_db($config);

    if (isset($_GET['delete'])) {
        delete_contact($pdo, (int) $_GET['delete']);
        $message = 'تم حذف جهة التواصل.';
    }

    if (isset($_GET['edit'])) {
        $editData = get_contact($pdo, (int) $_GET['edit']);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '') ?: null;
        $city = trim($_POST['city'] ?? '') ?: null;
        $notes = trim($_POST['notes'] ?? '') ?: null;
        $editId = (int) ($_POST['edit_id'] ?? 0);

        if ($name === '' || $phone === '') {
            $message = 'الاسم ورقم الهاتف مطلوبان.';
        } elseif ($editId > 0) {
            update_contact($pdo, $editId, $name, $phone, $email, $city, $notes);
            $message = 'تم تعديل جهة التواصل.';
            $editData = null;
        } else {
            create_contact($pdo, $name, $phone, $email, $city, $notes);
            $message = 'تم إضافة جهة التواصل.';
        }
    }

    $contacts = get_all_contacts($pdo, $config['allowed_sorts'], $sort, $search);
    $stats = get_stats($pdo);
    $dbError = null;
} catch (Throwable $e) {
    $contacts = [];
    $stats = ['total' => 0, 'cities' => []];
    $dbError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>القسم 4 (تطبيق الطالب) - دفتر العناوين</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"><h1>دفتر العناوين</h1></div>
<div class="container">
    <?php if ($dbError): ?><div class="db-error">خطأ في قاعدة البيانات: <?= e($dbError) ?></div><?php endif; ?>

    <div class="stats">
        <div class="stat-card"><div class="num"><?= (int) $stats['total'] ?></div><div class="label">جهات التواصل</div></div>
        <?php foreach (array_slice($stats['cities'], 0, 3) as $city): ?>
            <div class="stat-card"><div class="num"><?= (int) $city['count'] ?></div><div class="label"><?= e($city['city']) ?></div></div>
        <?php endforeach; ?>
    </div>

    <?php if ($message): ?><div class="message"><?= e($message) ?></div><?php endif; ?>

    <div class="grid">
        <div class="card">
            <h2><?= $editData ? 'تعديل جهة التواصل' : 'إضافة جهة تواصل' ?></h2>
            <form method="POST">
                <?php if ($editData): ?><input type="hidden" name="edit_id" value="<?= (int) $editData['id'] ?>"><?php endif; ?>
                <div class="form-group"><label>الاسم *</label><input type="text" name="name" required value="<?= e($editData['name'] ?? '') ?>"></div>
                <div class="form-group"><label>رقم الهاتف *</label><input type="text" name="phone" required value="<?= e($editData['phone'] ?? '') ?>"></div>
                <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" value="<?= e($editData['email'] ?? '') ?>"></div>
                <div class="form-group"><label>المدينة</label><input type="text" name="city" value="<?= e($editData['city'] ?? '') ?>"></div>
                <div class="form-group"><label>ملاحظات</label><textarea name="notes" rows="3"><?= e($editData['notes'] ?? '') ?></textarea></div>
                <button type="submit" class="btn btn-primary"><?= $editData ? 'حفظ' : 'إضافة' ?></button>
                <?php if ($editData): ?><a href="address_book.php" class="btn btn-cancel">إلغاء</a><?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2>جهات التواصل</h2>
            <form method="GET" class="search-bar">
                <input type="text" name="search" value="<?= e($search) ?>" placeholder="بحث...">
                <select name="sort">
                    <?php foreach ($config['allowed_sorts'] as $sortOption): ?>
                        <option value="<?= e($sortOption) ?>" <?= $sort === $sortOption ? 'selected' : '' ?>><?= e($sortOption) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn">تطبيق</button>
            </form>

            <table>
                <thead><tr><th>الاسم</th><th>الهاتف</th><th>المدينة</th><th>إجراءات</th></tr></thead>
                <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><b><?= e($contact['name']) ?></b><br><small><?= e($contact['email'] ?? '') ?></small></td>
                        <td><?= e($contact['phone']) ?></td>
                        <td><?= e($contact['city'] ?? '') ?></td>
                        <td>
                            <a href="?edit=<?= (int) $contact['id'] ?>" class="btn btn-edit">تعديل</a>
                            <a href="?delete=<?= (int) $contact['id'] ?>" class="btn btn-danger" onclick="return confirm('حذف جهة التواصل هذي؟')">حذف</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
