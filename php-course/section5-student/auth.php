<?php
// القسم 5 (تطبيق الطالب) — تسجيل الدخول والتسجيل
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/auth_functions.php';

$page  = $_GET['page'] ?? 'login';
$error = '';

// خروج
if ($page === 'logout') {
    logout(); // TODO: نفّذ هذي الدالة
    header("Location: auth.php");
    exit;
}

// تسجيل مستخدم جديد
if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'الرجاء ملء جميع الحقول';
    } else {
        $error = register($username, $password); // TODO: نفّذ هذي الدالة
        if ($error === '') {
            header("Location: auth.php?page=login&msg=registered");
            exit;
        }
    }
}

// تسجيل الدخول
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'الرجاء ملء جميع الحقول';
    } elseif (!login($username, $password)) { // TODO: نفّذ هذي الدالة
        $error = 'اسم المستخدم أو كلمة السر غلط';
    } else {
        header("Location: auth.php");
        exit;
    }
}

$user = get_user(); // TODO: نفّذ هذي الدالة
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body  { font-family: Arial; max-width: 420px; margin: 80px auto; text-align: center; padding: 20px; }
        input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
        .btn  { display: inline-block; background: #3f51b5; color: white; padding: 10px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; text-decoration: none; width: 100%; }
        .card { background: #f5f5f5; border-radius: 12px; padding: 30px; }
        .err  { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin: 8px 0; }
        .ok   { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 6px; margin: 8px 0; }
        .link { margin-top: 16px; font-size: 14px; }
        a     { color: #3f51b5; }
    </style>
</head>
<body>

<?php if (is_logged_in()): // TODO: نفّذ هذي الدالة ?>
    <div class="card">
        <h2>مرحباً <?= htmlspecialchars($user) ?>!</h2>
        <p>أنت مسجّل الدخول</p>
        <p style="font-size:12px;color:#888">Session ID: <?= session_id() ?></p>
        <br>
        <a href="?page=logout" class="btn" style="background:#f44336">تسجيل الخروج</a>
    </div>

<?php elseif ($page === 'register'): ?>
    <div class="card">
        <h2>حساب جديد</h2>
        <?php if ($error): ?><div class="err"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <input type="text"     name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر"    required>
            <br>
            <button class="btn" type="submit">إنشاء الحساب</button>
        </form>
        <p class="link"><a href="?page=login">عندك حساب؟ سجّل دخولك</a></p>
    </div>

<?php else: ?>
    <div class="card">
        <h2>تسجيل الدخول</h2>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'registered'): ?>
            <div class="ok">تم إنشاء الحساب! سجّل دخولك الآن.</div>
        <?php endif; ?>
        <?php if ($error): ?><div class="err"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <input type="text"     name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر"    required>
            <br>
            <button class="btn" type="submit">دخول</button>
        </form>
        <p class="link"><a href="?page=register">ما عندك حساب؟ سجّل الآن</a></p>
    </div>
<?php endif; ?>

</body>
</html>
