<?php

require_once __DIR__ . '/src/helpers.php';
require_once __DIR__ . '/src/validation_functions.php';

$config = require __DIR__ . '/src/config.php';

$errors = [];
$success = false;
$old = [];
$clean = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    $clean = clean_contact_input($_POST);
    $errors = validate_contact_form($clean, $config);

    if ($errors === []) {
        $success = true;
        $old = [];
    }
}

$searchQuery = trim($_GET['search'] ?? '');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>القسم 3 (تطبيق الطالب) - نموذج التواصل</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>نموذج التواصل</h1>

    <div class="get-demo">
        <p><b>مثال GET:</b> بيانات البحث تظهر في رابط الصفحة (URL).</p>
        <form method="GET">
            <input type="text" name="search" value="<?= e($searchQuery) ?>" placeholder="كلمة البحث...">
            <button type="submit">بحث</button>
        </form>
        <?php if ($searchQuery !== ''): ?>
            <p style="margin-top:8px;color:#1565C0;">قيمة البحث: <b><?= e($searchQuery) ?></b></p>
        <?php endif; ?>
    </div>

    <?php if ($success): ?>
        <div class="success-box">
            <h3>تم استلام رسالتك بنجاح.</h3>
            <p>في مشروع حقيقي راح نرسل إيميل أو نحفظ الرسالة في قاعدة البيانات.</p>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <div class="form-group">
                <label>الاسم الكامل <span class="required">*</span></label>
                <input type="text" name="name" value="<?= e($old['name'] ?? '') ?>" class="<?= isset($errors['name']) ? 'error' : '' ?>">
                <?php if (isset($errors['name'])): ?><div class="error-msg"><?= e($errors['name']) ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>البريد الإلكتروني <span class="required">*</span></label>
                <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" class="<?= isset($errors['email']) ? 'error' : '' ?>">
                <?php if (isset($errors['email'])): ?><div class="error-msg"><?= e($errors['email']) ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="tel" name="phone" value="<?= e($old['phone'] ?? '') ?>" class="<?= isset($errors['phone']) ? 'error' : '' ?>">
                <?php if (isset($errors['phone'])): ?><div class="error-msg"><?= e($errors['phone']) ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>الموضوع <span class="required">*</span></label>
                <select name="subject" class="<?= isset($errors['subject']) ? 'error' : '' ?>">
                    <option value="">اختر...</option>
                    <?php foreach ($config['subjects'] as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= ($old['subject'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['subject'])): ?><div class="error-msg"><?= e($errors['subject']) ?></div><?php endif; ?>
            </div>

            <div class="form-group">
                <label>الرسالة <span class="required">*</span></label>
                <textarea name="message" maxlength="<?= (int) $config['limits']['message_max'] ?>" class="<?= isset($errors['message']) ? 'error' : '' ?>"><?= e($old['message'] ?? '') ?></textarea>
                <?php if (isset($errors['message'])): ?><div class="error-msg"><?= e($errors['message']) ?></div><?php endif; ?>
            </div>

            <button type="submit" class="submit-btn">إرسال</button>
        </form>
    </div>
</div>
</body>
</html>
