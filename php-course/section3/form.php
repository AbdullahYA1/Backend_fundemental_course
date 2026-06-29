<?php
// القسم 3 — النماذج: GET و POST

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($message)) {
        $error = 'الرجاء ملء جميع الحقول';
    } else {
        $success = true;
    }
}

$search = htmlspecialchars($_GET['q'] ?? '');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نموذج التواصل</title>
    <style>
        body     { font-family: Arial; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, textarea { width: 100%; padding: 8px; margin: 6px 0 16px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button   { background: #4CAF50; color: white; padding: 10px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
        .ok  { background: #e8f5e9; color: #2e7d32; padding: 16px; border-radius: 8px; margin: 12px 0; }
        .err { background: #ffebee; color: #c62828; padding: 12px; border-radius: 8px; }
    </style>
</head>
<body>

<h1>نموذج التواصل</h1>

<!-- GET: البيانات تظهر في الرابط -->
<h3>مثال GET — البحث:</h3>
<form method="GET">
    <input type="text" name="q" value="<?= $search ?>" placeholder="ابحث عن شيء...">
    <button>بحث</button>
</form>
<?php if ($search): ?>
    <p>نتائج البحث عن: <b><?= $search ?></b></p>
<?php endif; ?>

<hr>

<!-- POST: البيانات مخفية في جسم الطلب -->
<h3>نموذج الرسالة — POST:</h3>

<?php if ($success): ?>
    <div class="ok">
        <b>تم الإرسال!</b><br>
        الاسم: <?= htmlspecialchars($_POST['name']) ?><br>
        الرسالة: <?= htmlspecialchars($_POST['message']) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="err"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <label>اسمك:</label>
    <input type="text" name="name" placeholder="مثال: أحمد" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

    <label>رسالتك:</label>
    <textarea name="message" rows="4" placeholder="اكتب رسالتك هنا..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>

    <button>إرسال</button>
</form>

</body>
</html>
