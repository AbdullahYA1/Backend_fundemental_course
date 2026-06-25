<?php

$config = require __DIR__ . '/src/config.php';

require_once __DIR__ . '/src/bootstrap.php';
require_once __DIR__ . '/src/auth_functions.php';

boot_session($config);

$errors = [];
$success = '';
$page = $_GET['page'] ?? 'home';

try {
    $pdo = get_auth_db($config);

    if ($page === 'logout') {
        logout_user();
        header('Location: ?page=login&msg=loggedout');
        exit;
    }

    if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $errors[] = 'الإيميل وكلمة السر مطلوبان.';
        } else {
            $result = login_user($pdo, $email, $password);
            if ($result['success']) {
                header('Location: ?page=dashboard');
                exit;
            }
            $errors[] = $result['error'];
        }
    }

    if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm = trim($_POST['confirm'] ?? '');

        if (mb_strlen($name, 'UTF-8') < 2) {
            $errors[] = 'الاسم يجب أن يكون حرفين على الأقل.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'الإيميل غير صحيح.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'كلمة السر يجب أن تكون 8 أحرف على الأقل.';
        }
        if ($password !== $confirm) {
            $errors[] = 'تأكيد كلمة السر غير مطابق.';
        }

        if ($errors === []) {
            $result = register_user($pdo, $name, $email, $password);
            if ($result['success']) {
                $success = 'تم إنشاء الحساب. تقدر تسجّل دخولك الآن.';
                $page = 'login';
            } else {
                $errors[] = $result['error'];
            }
        }
    }

    if ($page === 'dashboard') {
        require_login('?page=login');
    }

    $dbError = null;
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

$user = current_user();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>القسم 5 (تطبيق الطالب) - تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <h1>نظام المصادقة</h1>
    <div class="nav-links">
        <?php if (is_logged_in()): ?>
            <span style="color:rgba(255,255,255,0.7);font-size:14px"><?= e($user['name'] ?? '') ?></span>
            <a href="?page=dashboard">الداشبورد</a>
            <a href="?page=logout">تسجيل الخروج</a>
        <?php else: ?>
            <a href="?page=login">تسجيل الدخول</a>
            <a href="?page=register">حساب جديد</a>
        <?php endif; ?>
    </div>
</nav>

<div class="page">
    <?php if ($dbError): ?><div class="errors"><p>خطأ في قاعدة البيانات: <?= e($dbError) ?></p></div><?php endif; ?>
    <?php if ($success): ?><div class="success-msg"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($errors)): ?><div class="errors"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>

    <?php if ($page === 'register'): ?>
        <div class="auth-card">
            <h2>حساب جديد</h2>
            <form method="POST" action="?page=register">
                <div class="form-group"><label>الاسم</label><input type="text" name="name" required value="<?= e($_POST['name'] ?? '') ?>"></div>
                <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
                <div class="form-group"><label>كلمة السر</label><input type="password" name="password" required></div>
                <div class="form-group"><label>تأكيد كلمة السر</label><input type="password" name="confirm" required></div>
                <button type="submit" class="btn-submit">إنشاء الحساب</button>
            </form>
            <div class="link-text"><a href="?page=login">عندي حساب مسبقاً</a></div>
        </div>
    <?php elseif ($page === 'dashboard' && is_logged_in()): ?>
        <div class="dashboard" style="width:100%">
            <div class="welcome-card">
                <h2>مرحباً <?= e($user['name'] ?? '') ?></h2>
                <p>أنت مسجّل الدخول.</p>
                <a href="?page=logout" class="btn-logout">تسجيل الخروج</a>
            </div>
            <div class="session-info"><pre><?php print_r($_SESSION); ?></pre></div>
        </div>
    <?php else: ?>
        <div class="auth-card">
            <h2>تسجيل الدخول</h2>
            <?php if (($_GET['msg'] ?? '') === 'loggedout'): ?><div class="success-msg">تم تسجيل الخروج بنجاح.</div><?php endif; ?>
            <form method="POST" action="?page=login">
                <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" required autocomplete="email"></div>
                <div class="form-group"><label>كلمة السر</label><input type="password" name="password" required autocomplete="current-password"></div>
                <button type="submit" class="btn-submit">تسجيل الدخول</button>
            </form>
            <div class="link-text"><a href="?page=register">إنشاء حساب جديد</a></div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
