<?php
// القسم 3 — النماذج وبيانات المستخدم: GET, POST, Validation, Sanitization
// الملف موزّع على 3 ملفات: form.php (هذا) + functions.php (المنطق) + style.css (التصميم)

require_once 'functions.php';

$errors  = [];
$success = false;
$old     = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old    = $_POST;
    $clean  = clean_contact_input($_POST);
    $errors = validate_contact_form($clean);

    if (empty($errors)) {
        // هنا في مشروع حقيقي ترسل إيميل أو تحفظ في قاعدة بيانات
        $success = true;
        $old     = [];
    }
}

$search_query = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نموذج التواصل</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>نموذج التواصل</h1>

    <!-- مثال على GET -->
    <div class="get-demo">
        <p><b>مثال على GET — البحث:</b> (البيانات تظهر في الـ URL)</p>
        <form method="GET" action="">
            <input type="text" name="search" value="<?= $search_query ?>" placeholder="اكتب كلمة للبحث...">
            <button type="submit">بحث</button>
        </form>
        <?php if ($search_query): ?>
            <p style="margin-top:8px;color:#1565C0;">نتائج البحث عن: <b><?= $search_query ?></b></p>
        <?php endif; ?>
    </div>

    <div class="info-box">
        <b>GET vs POST:</b>
        GET → البيانات في الـ URL (للبحث والتصفية) |
        POST → البيانات مخفية (لكلمات السر والرسائل)
    </div>

    <?php if ($success): ?>
        <div class="success-box">
            <h3>تم إرسال رسالتك بنجاح!</h3>
            <p>شكراً لتواصلك معنا، سنرد عليك قريباً.</p>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="">

            <div class="form-group">
                <label>الاسم الكامل <span class="required">*</span></label>
                <input type="text" name="name"
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                       class="<?= isset($errors['name']) ? 'error' : '' ?>"
                       placeholder="مثال: أحمد محمد">
                <?php if (isset($errors['name'])): ?>
                    <div class="error-msg"><?= $errors['name'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>البريد الإلكتروني <span class="required">*</span></label>
                <input type="email" name="email"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                       class="<?= isset($errors['email']) ? 'error' : '' ?>"
                       placeholder="مثال: ahmed@example.com">
                <?php if (isset($errors['email'])): ?>
                    <div class="error-msg"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>رقم الجوال <span style="color:#888;font-weight:normal">(اختياري)</span></label>
                <input type="tel" name="phone"
                       value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                       class="<?= isset($errors['phone']) ? 'error' : '' ?>"
                       placeholder="مثال: 0512345678">
                <?php if (isset($errors['phone'])): ?>
                    <div class="error-msg"><?= $errors['phone'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>الموضوع <span class="required">*</span></label>
                <select name="subject" class="<?= isset($errors['subject']) ? 'error' : '' ?>">
                    <option value="">— اختر الموضوع —</option>
                    <option value="استفسار" <?= ($old['subject'] ?? '') === 'استفسار' ? 'selected' : '' ?>>استفسار عام</option>
                    <option value="شكوى"    <?= ($old['subject'] ?? '') === 'شكوى'    ? 'selected' : '' ?>>شكوى</option>
                    <option value="اقتراح"  <?= ($old['subject'] ?? '') === 'اقتراح'  ? 'selected' : '' ?>>اقتراح</option>
                    <option value="دعم"     <?= ($old['subject'] ?? '') === 'دعم'     ? 'selected' : '' ?>>دعم فني</option>
                </select>
                <?php if (isset($errors['subject'])): ?>
                    <div class="error-msg"><?= $errors['subject'] ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>الرسالة <span class="required">*</span></label>
                <textarea name="message" maxlength="1000"
                          class="<?= isset($errors['message']) ? 'error' : '' ?>"
                          placeholder="اكتب رسالتك هنا..."><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
                <div class="char-count">الحد الأقصى: 1000 حرف</div>
                <?php if (isset($errors['message'])): ?>
                    <div class="error-msg"><?= $errors['message'] ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="submit-btn">إرسال الرسالة</button>

        </form>
    </div>

    <!-- عرض ما وصل من POST للتعليم -->
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)): ?>
        <div style="margin-top:24px;background:#f5f5f5;padding:16px;border-radius:8px;">
            <h3>للتعليم — ما وصل بـ POST:</h3>
            <pre><?php print_r($_POST); ?></pre>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
