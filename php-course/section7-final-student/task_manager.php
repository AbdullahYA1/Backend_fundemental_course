<?php

$config = require __DIR__ . '/src/config.php';

require_once __DIR__ . '/src/bootstrap.php';
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/tasks.php';
require_once __DIR__ . '/src/api.php';

boot_app($config);

$pdo = db($config);
$action = $_GET['action'] ?? (auth() ? 'dashboard' : 'login');

if (str_starts_with($action, 'api_')) {
    handle_api($pdo, substr($action, 4));
}

if (in_array($action, ['login', 'logout', 'register'], true)) {
    handle_auth_action($pdo, $action);
}

if (in_array($action, ['create', 'delete', 'update_status', 'edit'], true)) {
    handle_tasks_action($pdo, $config, $action);
}

$user = auth();
$dashboard = null;
if ($action === 'dashboard') {
    require_auth();
    $user = auth();
    $dashboard = get_dashboard_data($pdo, $config, (int) $user['id'], $_GET);
}

$success = flash('success');
$error = flash('error');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>القسم 7 (تطبيق الطالب) - مدير المهام</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="nav">
    <div class="nav-brand">مدير المهام</div>
    <div class="nav-links">
        <?php if ($user): ?>
            <span><?= e($user['name']) ?></span>
            <a href="?action=api_tasks" target="_blank">API</a>
            <a href="?action=logout" class="logout">خروج</a>
        <?php else: ?>
            <a href="?action=login">دخول</a>
            <a href="?action=register">تسجيل</a>
        <?php endif; ?>
    </div>
</nav>

<?php if ($success): ?><div class="container"><div class="flash flash-success"><?= e($success) ?></div></div><?php endif; ?>
<?php if ($error): ?><div class="container"><div class="flash flash-error"><?= e($error) ?></div></div><?php endif; ?>

<?php if ($action === 'dashboard' && $dashboard): ?>
    <?php
    $tasks = $dashboard['tasks'];
    $stats = $dashboard['stats'];
    $editTask = $dashboard['edit_task'];
    $filter = $dashboard['filter'];
    $sort = $dashboard['sort'];
    $priorityLabels = ['high' => 'عالية', 'medium' => 'متوسطة', 'low' => 'منخفضة'];
    $statusLabels = ['pending' => 'قيد الانتظار', 'in_progress' => 'جارية', 'done' => 'مكتملة'];
    ?>
    <div class="container">
        <div class="stats">
            <div class="stat-card"><div class="num num-total"><?= $stats['total'] ?></div><div class="lbl">الإجمالي</div></div>
            <div class="stat-card"><div class="num num-pending"><?= $stats['pending'] ?></div><div class="lbl">قيد الانتظار</div></div>
            <div class="stat-card"><div class="num num-progress"><?= $stats['in_progress'] ?></div><div class="lbl">جارية</div></div>
            <div class="stat-card"><div class="num num-done"><?= $stats['done'] ?></div><div class="lbl">مكتملة</div></div>
        </div>

        <div class="main-grid">
            <div class="card">
                <h3><?= $editTask ? 'تعديل المهمة' : 'مهمة جديدة' ?></h3>
                <form method="POST" action="?action=<?= $editTask ? 'edit' : 'create' ?>">
                    <?php if ($editTask): ?><input type="hidden" name="id" value="<?= (int) $editTask['id'] ?>"><?php endif; ?>
                    <div class="form-group"><label>العنوان *</label><input type="text" name="title" required value="<?= e($editTask['title'] ?? '') ?>"></div>
                    <div class="form-group"><label>الوصف</label><textarea name="description"><?= e($editTask['description'] ?? '') ?></textarea></div>
                    <div class="form-group">
                        <label>الأولوية</label>
                        <select name="priority">
                            <?php foreach ($priorityLabels as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= ($editTask['priority'] ?? 'medium') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if ($editTask): ?>
                        <div class="form-group">
                            <label>الحالة</label>
                            <select name="status">
                                <?php foreach ($statusLabels as $value => $label): ?>
                                    <option value="<?= e($value) ?>" <?= $editTask['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="form-group"><label>تاريخ الاستحقاق</label><input type="date" name="due_date" value="<?= e($editTask['due_date'] ?? '') ?>"></div>
                    <button type="submit" class="btn btn-primary btn-block"><?= $editTask ? 'حفظ' : 'إضافة' ?></button>
                    <?php if ($editTask): ?><a href="?action=dashboard" class="btn">إلغاء</a><?php endif; ?>
                </form>
            </div>

            <div class="card">
                <h3>مهامك (<?= count($tasks) ?>)</h3>
                <div class="filters">
                    <?php foreach (['all' => 'الكل'] + $statusLabels as $value => $label): ?>
                        <a href="?action=dashboard&filter=<?= e($value) ?>&sort=<?= e($sort) ?>" class="<?= $filter === $value ? 'active' : '' ?>"><?= e($label) ?></a>
                    <?php endforeach; ?>
                </div>

                <div class="sort-row">
                    <span>ترتيب:</span>
                    <select onchange="location.href='?action=dashboard&filter=<?= e($filter) ?>&sort='+this.value">
                        <?php foreach ($config['task']['sorts'] as $sortOption): ?>
                            <option value="<?= e($sortOption) ?>" <?= $sort === $sortOption ? 'selected' : '' ?>><?= e($sortOption) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="task-list">
                    <?php foreach ($tasks as $task): ?>
                        <div class="task-item priority-<?= e($task['priority']) ?> status-<?= e($task['status']) ?>">
                            <div class="task-header">
                                <div class="task-title"><?= e($task['title']) ?></div>
                                <div class="task-badges">
                                    <span class="badge badge-<?= e($task['priority']) ?>"><?= e($priorityLabels[$task['priority']] ?? $task['priority']) ?></span>
                                    <span class="badge badge-<?= e(str_replace('_', '-', $task['status'])) ?>"><?= e($statusLabels[$task['status']] ?? $task['status']) ?></span>
                                </div>
                            </div>
                            <?php if ($task['description']): ?><div class="task-desc"><?= e(mb_substr($task['description'], 0, 100, 'UTF-8')) ?></div><?php endif; ?>
                            <div class="task-actions">
                                <form method="POST" action="?action=update_status" class="status-form">
                                    <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <?php foreach ($statusLabels as $value => $label): ?>
                                            <option value="<?= e($value) ?>" <?= $task['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                                <a class="btn btn-warning" href="?action=dashboard&filter=<?= e($filter) ?>&sort=<?= e($sort) ?>&edit_id=<?= (int) $task['id'] ?>">تعديل</a>
                                <form method="POST" action="?action=delete" onsubmit="return confirm('حذف هذي المهمة؟')">
                                    <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                                    <button type="submit" class="btn btn-danger">حذف</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($tasks === []): ?><div class="empty"><p>لا توجد مهام حالياً.</p></div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php elseif ($action === 'register'): ?>
    <div class="auth-wrap">
        <div class="auth-card">
            <h2>حساب جديد</h2>
            <form method="POST" action="?action=register">
                <div class="form-group"><label>الاسم</label><input type="text" name="name" required></div>
                <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" required></div>
                <div class="form-group"><label>كلمة السر</label><input type="password" name="password" required></div>
                <div class="form-group"><label>تأكيد كلمة السر</label><input type="password" name="confirm" required></div>
                <button type="submit" class="btn btn-primary btn-block">إنشاء الحساب</button>
            </form>
            <div class="link-row"><a href="?action=login">سجّل دخولك</a></div>
        </div>
    </div>
<?php else: ?>
    <div class="auth-wrap">
        <div class="auth-card">
            <h2>مدير المهام</h2>
            <?php if (($_GET['msg'] ?? '') === 'out'): ?><div class="flash flash-success">تم تسجيل الخروج بنجاح.</div><?php endif; ?>
            <form method="POST" action="?action=login">
                <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" required autocomplete="email"></div>
                <div class="form-group"><label>كلمة السر</label><input type="password" name="password" required autocomplete="current-password"></div>
                <button type="submit" class="btn btn-primary btn-block">تسجيل الدخول</button>
            </form>
            <div class="link-row"><a href="?action=register">إنشاء حساب</a></div>
        </div>
    </div>
<?php endif; ?>
</body>
</html>
