<?php
// القسم 5 — الجلسات وتسجيل الدخول: Sessions, Cookies & Authentication
// الملف موزّع: config.php (الجلسة والاتصال) + functions.php (المصادقة) + style.css + هذا الملف (الصفحة)

require_once 'functions.php';

$page    = $_GET['page'] ?? 'home';
$errors  = [];
$success = '';

if ($page === 'logout') {
    logout_user();
    header("Location: ?page=login&msg=loggedout");
    exit;
}

if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $errors[] = 'الإيميل وكلمة السر مطلوبان';
    } else {
        $result = login_user($email, $password);
        if ($result['success']) {
            header("Location: ?page=dashboard");
            exit;
        }
        $errors[] = $result['error'];
    }
}

if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = htmlspecialchars(trim($_POST['name']     ?? ''));
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if (mb_strlen($name, 'UTF-8') < 2)               $errors[] = 'الاسم قصير جداً';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))  $errors[] = 'الإيميل غير صحيح';
    if (strlen($password) < 8)                       $errors[] = 'كلمة السر 8 أحرف على الأقل';
    if ($password !== $confirm)                       $errors[] = 'كلمة السر والتأكيد غير متطابقين';

    if (empty($errors)) {
        $result = register_user($name, $email, $password);
        if ($result['success']) {
            $success = 'تم تسجيل حسابك! سجّل دخولك الآن.';
            $page    = 'login';
        } else {
            $errors[] = $result['error'];
        }
    }
}

if ($page === 'dashboard') require_login('?page=login');

$user = current_user();

// مثال الكوكيز: حفظ "تذكّرني" لمدة 30 يوم
if (isset($_POST['remember']) && is_logged_in()) {
    setcookie('remembered_email', $_SESSION['user_email'], time() + (30 * 24 * 60 * 60), '/');
}

$remembered_email = $_COOKIE['remembered_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h1>نظام المصادقة</h1>
    <div class="nav-links">
        <?php if (is_logged_in()): ?>
            <span style="color:rgba(255,255,255,0.7);font-size:14px"><?= htmlspecialchars($user['name']) ?></span>
            <a href="?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">الداشبورد</a>
            <a href="?page=logout">تسجيل الخروج</a>
        <?php else: ?>
            <a href="?page=login"    class="<?= $page === 'login'    ? 'active' : '' ?>">تسجيل الدخول</a>
            <a href="?page=register" class="<?= $page === 'register' ? 'active' : '' ?>">حساب جديد</a>
        <?php endif; ?>
    </div>
</nav>

<div class="page">

<?php if ($page === 'login' || ($page === 'home' && !is_logged_in())): ?>
    <div class="auth-card">
        <h2>أهلاً وسهلاً</h2>
        <p>سجّل دخولك للمتابعة</p>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'loggedout'): ?>
            <div class="success-msg">تم تسجيل الخروج بنجاح</div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-msg"><?= $success ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <?php foreach ($errors as $err): ?><p><?= $err ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="?page=login">
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" required
                       value="<?= htmlspecialchars($_POST['email'] ?? $remembered_email) ?>"
                       placeholder="your@email.com" autocomplete="email">
            </div>
            <div class="form-group">
                <label>كلمة السر</label>
                <input type="password" name="password" required placeholder="••••••••" autocomplete="current-password">
            </div>
            <div class="form-group">
                <label class="remember-label">
                    <input type="checkbox" name="remember" value="1" <?= $remembered_email ? 'checked' : '' ?>>
                    تذكّرني (30 يوم)
                </label>
            </div>
            <button type="submit" class="btn-submit">تسجيل الدخول</button>
        </form>

        <div class="link-text">
            ما عندك حساب؟ <a href="?page=register">سجّل الآن مجاناً</a>
        </div>

        <div style="margin-top:20px;padding:12px;background:#f5f5f5;border-radius:8px;font-size:12px;color:#888;">
            <b>للاختبار:</b> أنشئ حساباً جديداً أولاً، ثم سجّل دخول
        </div>
    </div>

<?php elseif ($page === 'register'): ?>
    <div class="auth-card">
        <h2>حساب جديد</h2>
        <p>انضم إلينا مجاناً</p>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <?php foreach ($errors as $err): ?><p><?= $err ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="?page=register">
            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="name" required
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                       placeholder="أحمد محمد">
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="your@email.com">
            </div>
            <div class="form-group">
                <label>كلمة السر</label>
                <input type="password" name="password" required placeholder="8 أحرف على الأقل">
                <div class="password-hint">كلمة السر راح تُشفّر تلقائياً</div>
            </div>
            <div class="form-group">
                <label>تأكيد كلمة السر</label>
                <input type="password" name="confirm" required placeholder="أعد كتابة كلمة السر">
            </div>
            <button type="submit" class="btn-submit">إنشاء الحساب</button>
        </form>

        <div class="link-text">
            عندك حساب؟ <a href="?page=login">سجّل دخولك</a>
        </div>
    </div>

<?php elseif ($page === 'dashboard' && is_logged_in()): ?>
    <div class="dashboard" style="width:100%">
        <div class="welcome-card">
            <h2>مرحباً <?= htmlspecialchars($user['name']) ?></h2>
            <p>أهلاً بك في لوحة التحكم. أنت مسجّل الدخول بنجاح!</p>
            <a href="?page=logout" class="btn-logout">تسجيل الخروج</a>
        </div>

        <div class="info-grid">
            <div class="info-card">
                <h4>اسم المستخدم</h4>
                <div class="value"><?= htmlspecialchars($user['name']) ?></div>
            </div>
            <div class="info-card">
                <h4>البريد الإلكتروني</h4>
                <div class="value" style="font-size:14px"><?= htmlspecialchars($user['email']) ?></div>
            </div>
            <div class="info-card">
                <h4>الدور الوظيفي</h4>
                <div class="value"><span class="role-badge"><?= $user['role'] ?></span></div>
            </div>
            <div class="info-card">
                <h4>حالة الجلسة</h4>
                <div class="value" style="color:#4CAF50">نشطة</div>
            </div>
        </div>

        <div class="session-info">
            <h3>للتعليم — بيانات الـ Session الحالية:</h3>
            <pre><?php print_r($_SESSION); ?></pre>
        </div>

        <?php if ($remembered_email): ?>
            <div class="session-info" style="margin-top:16px">
                <h3>كوكيز محفوظة:</h3>
                <p>تذكّر الإيميل: <b><?= htmlspecialchars($remembered_email) ?></b> (تنتهي بعد 30 يوم)</p>
            </div>
        <?php endif; ?>
    </div>

<?php else: ?>
    <div class="auth-card" style="max-width:500px;text-align:center">
        <h2>نظام المصادقة</h2>
        <p>مشروع القسم 5 — Sessions, Cookies & Authentication</p>
        <div style="margin-top:24px;display:flex;gap:12px;justify-content:center;">
            <a href="?page=login" style="padding:12px 24px;background:#3f51b5;color:white;text-decoration:none;border-radius:8px;font-weight:600;">تسجيل الدخول</a>
            <a href="?page=register" style="padding:12px 24px;background:#4CAF50;color:white;text-decoration:none;border-radius:8px;font-weight:600;">حساب جديد</a>
        </div>
    </div>
<?php endif; ?>

</div>
</body>
</html>
