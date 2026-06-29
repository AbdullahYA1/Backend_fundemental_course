<?php
// القسم 4 (تطبيق الطالب) — الملاحظات

require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/contact_functions.php';

// حذف
if (isset($_GET['delete'])) {
    delete_note((int) $_GET['delete']); // TODO: نفّذ هذي الدالة
    header("Location: address_book.php");
    exit;
}

// إضافة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $note = trim($_POST['note'] ?? '');
    if ($name && $note) {
        add_note($name, $note); // TODO: نفّذ هذي الدالة
    }
    header("Location: address_book.php");
    exit;
}

$notes = get_notes(); // TODO: نفّذ هذي الدالة
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>القسم 4 — الملاحظات</title>
    <style>
        body  { font-family: Arial; max-width: 600px; margin: 40px auto; padding: 20px; }
        input, textarea { width: 100%; padding: 8px; margin: 4px 0 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .add-btn { background: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        .card { background: #f9f9f9; border: 1px solid #ddd; border-radius: 8px; padding: 12px 16px; margin: 8px 0; overflow: hidden; }
    </style>
</head>
<body>

<h1>الملاحظات</h1>

<h3>أضف ملاحظة:</h3>
<form method="POST">
    <label>اسمك:</label>
    <input type="text" name="name" placeholder="مثال: أحمد" required>
    <label>الملاحظة:</label>
    <textarea name="note" rows="3" placeholder="اكتب ملاحظتك..." required></textarea>
    <button class="add-btn">إضافة</button>
</form>

<hr>
<h3>الملاحظات المحفوظة (<?= count($notes) ?>):</h3>

<?php if (empty($notes)): ?>
    <p style="color:#999">لا توجد ملاحظات بعد.</p>
<?php endif; ?>

<?php foreach ($notes as $n): ?>
    <div class="card">
        <a href="?delete=<?= $n['id'] ?>"
           onclick="return confirm('حذف هذه الملاحظة؟')"
           style="float:left;background:#f44336;color:white;padding:4px 12px;border-radius:4px;text-decoration:none;font-size:13px">حذف</a>
        <b><?= htmlspecialchars($n['name']) ?></b>
        <p style="margin:4px 0"><?= htmlspecialchars($n['note']) ?></p>
        <small style="color:#999"><?= $n['created_at'] ?></small>
    </div>
<?php endforeach; ?>

</body>
</html>
