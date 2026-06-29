<?php
// القسم 7 — المشروع النهائي: قائمة المهام
// يجمع كل اللي تعلمناه: Session + MySQL + Forms

require_once 'config.php';

// دخول بالاسم فقط
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_name'])) {
    $_SESSION['user'] = htmlspecialchars(trim($_POST['user_name']));
    header("Location: task_manager.php");
    exit;
}

// خروج
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: task_manager.php");
    exit;
}

$user  = $_SESSION['user'] ?? null;
$tasks = [];

if ($user) {
    $pdo = db();

    // إضافة مهمة
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
        $title = trim($_POST['title']);
        if ($title) {
            $pdo->prepare("INSERT INTO tasks (user, title) VALUES (?, ?)")->execute([$user, $title]);
        }
        header("Location: task_manager.php");
        exit;
    }

    // تغيير الحالة (تم / لم يتم)
    if (isset($_GET['toggle'])) {
        $pdo->prepare("UPDATE tasks SET done = 1 - done WHERE id = ? AND user = ?")->execute([(int) $_GET['toggle'], $user]);
        header("Location: task_manager.php");
        exit;
    }

    // حذف مهمة
    if (isset($_GET['delete'])) {
        $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user = ?")->execute([(int) $_GET['delete'], $user]);
        header("Location: task_manager.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE user = ? ORDER BY done, created_at DESC");
    $stmt->execute([$user]);
    $tasks = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة المهام</title>
    <style>
        body     { font-family: Arial; max-width: 550px; margin: 40px auto; padding: 20px; }
        input    { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; }
        .btn     { padding: 10px 18px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .green   { background: #4CAF50; color: white; }
        .blue    { background: #2196F3; color: white; }
        .red     { background: #f44336; color: white; }
        .task    { display: flex; align-items: center; gap: 8px; padding: 12px; border: 1px solid #eee; border-radius: 8px; margin: 6px 0; }
        .done .title { text-decoration: line-through; color: #aaa; }
        .title   { flex: 1; }
        .add-row { display: flex; gap: 8px; margin: 16px 0; }
    </style>
</head>
<body>

<?php if (!$user): ?>

    <h1>قائمة المهام</h1>
    <p>ادخل اسمك لتبدأ:</p>
    <form method="POST">
        <div class="add-row">
            <input type="text" name="user_name" placeholder="اسمك..." required>
            <button class="btn green" type="submit">دخول</button>
        </div>
    </form>

<?php else: ?>

    <div style="display:flex;justify-content:space-between;align-items:center">
        <h1>مهام <?= $user ?></h1>
        <a href="?logout=1" style="color:#f44336;text-decoration:none;font-size:14px">خروج</a>
    </div>

    <form method="POST">
        <div class="add-row">
            <input type="text" name="title" placeholder="أضف مهمة جديدة..." required>
            <button class="btn green" type="submit">إضافة</button>
        </div>
    </form>

    <hr>

    <?php if (empty($tasks)): ?>
        <p style="color:#999;text-align:center">لا توجد مهام بعد، أضف واحدة!</p>
    <?php endif; ?>

    <?php foreach ($tasks as $t): ?>
        <div class="task <?= $t['done'] ? 'done' : '' ?>">
            <span class="title"><?= htmlspecialchars($t['title']) ?></span>
            <a href="?toggle=<?= $t['id'] ?>">
                <button class="btn blue"><?= $t['done'] ? 'تراجع' : 'تم ✓' ?></button>
            </a>
            <a href="?delete=<?= $t['id'] ?>" onclick="return confirm('حذف؟')">
                <button class="btn red">حذف</button>
            </a>
        </div>
    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>
