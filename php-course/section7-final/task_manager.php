<?php
// القسم 7 — المشروع النهائي: تطبيق إدارة المهام
// يجمع كل الأشياء اللي تعلمناها: Auth + Sessions + MySQL + API
// الملف موزّع: config.php (الاتصال والجلسة) + functions.php (المنطق) + style.css + هذا الملف (الراوتر والعرض)

require_once 'functions.php';

// ===== Router — يقرر شو الصفحة المطلوبة من $_GET['action'] =====

$action = $_GET['action'] ?? (auth() ? 'dashboard' : 'login');

// API requests
if (str_starts_with($action, 'api_')) {
    handle_api(substr($action, 4));
}

// Auth
if (in_array($action, ['login', 'logout', 'register'])) {
    handle_auth($action);
}

// Task actions
if (in_array($action, ['create', 'delete', 'update_status', 'edit'])) {
    handle_tasks($action);
}

// ===== تجهيز البيانات اللي تحتاجها صفحة الداشبورد =====
$user = auth();
if ($action === 'dashboard' && $user) {
    $uid      = $user['id'];
    $filter   = $_GET['filter'] ?? 'all';
    $sort     = $_GET['sort']   ?? 'priority';
    $edit_id  = isset($_GET['edit_id']) ? (int) $_GET['edit_id'] : null;

    $where = "WHERE user_id = $uid";
    if ($filter !== 'all' && in_array($filter, ['pending','in_progress','done'])) {
        $where .= " AND status = '$filter'";
    }

    // ترتيب النتائج حسب اختيار المستخدم
    if ($sort === 'date') {
        $order = "created_at DESC";
    } elseif ($sort === 'title') {
        $order = "title ASC";
    } elseif ($sort === 'status') {
        $order = "FIELD(status,'in_progress','pending','done')";
    } else {
        $order = "FIELD(priority,'high','medium','low'), created_at DESC";
    }

    $tasks_stmt = db()->prepare("SELECT * FROM tasks $where ORDER BY $order");
    $tasks_stmt->execute();
    $tasks = $tasks_stmt->fetchAll();

    // إحصائيات بسيطة: كم مهمة بكل حالة
    $stats = ['pending' => 0, 'in_progress' => 0, 'done' => 0, 'total' => 0];
    $stats_stmt = db()->prepare("SELECT status, COUNT(*) as cnt FROM tasks WHERE user_id=? GROUP BY status");
    $stats_stmt->execute([$uid]);
    foreach ($stats_stmt->fetchAll() as $row) {
        $stats[$row['status']] = (int) $row['cnt'];
        $stats['total'] += (int) $row['cnt'];
    }

    // إذا المستخدم ضاغط "تعديل" على مهمة، نجيبها
    $edit_task = null;
    if ($edit_id) {
        $es = db()->prepare("SELECT * FROM tasks WHERE id=? AND user_id=?");
        $es->execute([$edit_id, $uid]);
        $edit_task = $es->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>مدير المهام</title>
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

<?php
// ===== عرض الصفحة المناسبة حسب $action =====

$success_msg = flash('success');
$error_msg   = flash('error');

if ($action === 'dashboard' && $user):
?>
<div class="container">

    <!-- Flash -->
    <?php if ($success_msg): ?><div class="flash flash-success"><?= $success_msg ?></div><?php endif; ?>
    <?php if ($error_msg):   ?><div class="flash flash-error"><?= $error_msg ?></div><?php endif; ?>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="num num-total"><?= $stats['total'] ?></div>
            <div class="lbl">إجمالي المهام</div>
        </div>
        <div class="stat-card">
            <div class="num num-pending"><?= $stats['pending'] ?></div>
            <div class="lbl">قيد الانتظار</div>
        </div>
        <div class="stat-card">
            <div class="num num-progress"><?= $stats['in_progress'] ?></div>
            <div class="lbl">جارية</div>
        </div>
        <div class="stat-card">
            <div class="num num-done"><?= $stats['done'] ?></div>
            <div class="lbl">مكتملة</div>
        </div>
    </div>

    <div class="main-grid">

        <!-- Sidebar: إضافة / تعديل -->
        <div>
            <div class="card">
                <h3><?= $edit_task ? 'تعديل المهمة' : 'مهمة جديدة' ?></h3>
                <form method="POST" action="?action=<?= $edit_task ? 'edit' : 'create' ?>">
                    <?php if ($edit_task): ?>
                        <input type="hidden" name="id" value="<?= $edit_task['id'] ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>عنوان المهمة *</label>
                        <input type="text" name="title" required maxlength="200"
                               value="<?= $edit_task ? e($edit_task['title']) : '' ?>"
                               placeholder="ماذا تريد أن تنجز؟">
                    </div>
                    <div class="form-group">
                        <label>الوصف (اختياري)</label>
                        <textarea name="description" placeholder="تفاصيل إضافية..."><?= $edit_task ? e($edit_task['description'] ?? '') : '' ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>الأولوية</label>
                        <select name="priority">
                            <?php foreach (['high' => 'عالية', 'medium' => 'متوسطة', 'low' => 'منخفضة'] as $v => $l): ?>
                                <option value="<?= $v ?>" <?= ($edit_task['priority'] ?? 'medium') === $v ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if ($edit_task): ?>
                    <div class="form-group">
                        <label>الحالة</label>
                        <select name="status">
                            <?php foreach (['pending' => 'قيد الانتظار', 'in_progress' => 'جارية', 'done' => 'مكتملة'] as $v => $l): ?>
                                <option value="<?= $v ?>" <?= $edit_task['status'] === $v ? 'selected' : '' ?>><?= $l ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label>تاريخ الاستحقاق (اختياري)</label>
                        <input type="date" name="due_date" value="<?= $edit_task['due_date'] ?? '' ?>">
                    </div>
                    <div style="display:flex;gap:8px;">
                        <button type="submit" class="btn btn-primary btn-block">
                            <?= $edit_task ? 'حفظ التعديلات' : 'إضافة المهمة' ?>
                        </button>
                        <?php if ($edit_task): ?>
                            <a href="?action=dashboard" class="btn" style="background:#9e9e9e;color:white;white-space:nowrap">إلغاء</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- API section -->
            <div class="api-section">
                <div class="api-card">
                    <h3>API Endpoints</h3>
                    <div class="api-endpoint">
                        <span>مهامك</span>
                        <span class="method get">GET</span>
                    </div>
                    <a href="?action=api_tasks" target="_blank" style="display:block;text-align:center;margin:8px 0;color:rgba(255,255,255,0.7);font-size:13px;">?action=api_tasks</a>
                    <div class="api-endpoint">
                        <span>إحصائيات</span>
                        <span class="method get">GET</span>
                    </div>
                    <a href="?action=api_stats" target="_blank" style="display:block;text-align:center;color:rgba(255,255,255,0.7);font-size:13px;">?action=api_stats</a>
                    <p style="font-size:12px;color:rgba(255,255,255,0.5);margin-top:12px;">جرّبها بـ Thunder Client في VS Code</p>
                </div>
            </div>
        </div>

        <!-- Main: قائمة المهام -->
        <div>
            <div class="card">
                <h3>مهامك (<?= count($tasks) ?>)</h3>

                <!-- فلاتر -->
                <div class="filters">
                    <?php foreach (['all' => 'الكل', 'pending' => 'قيد الانتظار', 'in_progress' => 'جارية', 'done' => 'مكتملة'] as $f => $l): ?>
                        <a href="?action=dashboard&filter=<?= $f ?>&sort=<?= $sort ?>"
                           class="<?= $filter === $f ? 'active' : '' ?>"><?= $l ?></a>
                    <?php endforeach; ?>
                </div>

                <!-- ترتيب -->
                <div class="sort-row">
                    <span>ترتيب:</span>
                    <select onchange="location.href='?action=dashboard&filter=<?= $filter ?>&sort='+this.value">
                        <?php foreach (['priority' => 'الأولوية', 'date' => 'التاريخ', 'title' => 'الاسم', 'status' => 'الحالة'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= $sort === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- المهام -->
                <div class="task-list">
                    <?php if (empty($tasks)): ?>
                        <div class="empty">
                            <p>لا توجد مهام <?= $filter !== 'all' ? "بحالة \"$filter\"" : '' ?></p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($tasks as $task): ?>
                            <div class="task-item priority-<?= $task['priority'] ?> status-<?= $task['status'] ?>">

                                <div class="task-header">
                                    <div class="task-title"><?= e($task['title']) ?></div>
                                    <div class="task-badges">
                                        <?php
                                        $priority_labels = ['high' => 'عالية', 'medium' => 'متوسطة', 'low' => 'منخفضة'];
                                        $status_labels   = ['pending' => 'انتظار', 'in_progress' => 'جارية', 'done' => 'مكتملة'];
                                        ?>
                                        <span class="badge badge-<?= $task['priority'] ?>"><?= $priority_labels[$task['priority']] ?></span>
                                        <span class="badge badge-<?= str_replace('_','-',$task['status']) ?>"><?= $status_labels[$task['status']] ?></span>
                                    </div>
                                </div>

                                <?php if ($task['description']): ?>
                                    <div class="task-desc"><?= e(mb_substr($task['description'], 0, 100, 'UTF-8')) ?><?= mb_strlen($task['description'], 'UTF-8') > 100 ? '...' : '' ?></div>
                                <?php endif; ?>

                                <div class="task-meta">
                                    <span><?= date('Y/m/d', strtotime($task['created_at'])) ?></span>
                                    <?php if ($task['due_date']): ?>
                                        <?php $overdue = strtotime($task['due_date']) < time() && $task['status'] !== 'done'; ?>
                                        <span class="<?= $overdue ? 'overdue' : '' ?>">
                                            <?= $overdue ? 'متأخرة: ' : 'الاستحقاق: ' ?><?= $task['due_date'] ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="task-actions">
                                    <!-- تحديث الحالة سريع -->
                                    <form method="POST" action="?action=update_status" class="status-form">
                                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <?php foreach (['pending', 'in_progress', 'done'] as $v): ?>
                                                <option value="<?= $v ?>" <?= $task['status'] === $v ? 'selected' : '' ?>><?= $status_labels[$v] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>

                                    <a href="?action=dashboard&filter=<?= $filter ?>&sort=<?= $sort ?>&edit_id=<?= $task['id'] ?>"
                                       class="btn btn-warning">تعديل</a>

                                    <form method="POST" action="?action=delete" onsubmit="return confirm('حذف \'<?= e($task['title']) ?>\'؟')">
                                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                                        <button type="submit" class="btn btn-danger">حذف</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php elseif ($action === 'register'): ?>
<div class="auth-wrap">
    <div class="auth-card">
        <h2>حساب جديد</h2>
        <div class="subtitle">انضم مجاناً وابدأ تنظيم مهامك</div>
        <?php if ($error_msg): ?><div class="flash flash-error"><?= $error_msg ?></div><?php endif; ?>
        <form method="POST" action="?action=register">
            <div class="form-group"><label>الاسم الكامل</label><input type="text" name="name" required placeholder="أحمد محمد" value="<?= e($_POST['name'] ?? '') ?>"></div>
            <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" required placeholder="your@email.com" value="<?= e($_POST['email'] ?? '') ?>"></div>
            <div class="form-group"><label>كلمة السر (8 أحرف+)</label><input type="password" name="password" required placeholder="••••••••"></div>
            <div class="form-group"><label>تأكيد كلمة السر</label><input type="password" name="confirm" required placeholder="••••••••"></div>
            <button type="submit" class="btn btn-primary btn-block">إنشاء الحساب</button>
        </form>
        <div class="link-row">عندك حساب؟ <a href="?action=login">سجّل دخولك</a></div>
    </div>
</div>

<?php else: // صفحة تسجيل الدخول ?>
<div class="auth-wrap">
    <div class="auth-card">
        <h2>مدير المهام</h2>
        <div class="subtitle">سجّل دخولك للمتابعة</div>
        <?php if ($success_msg): ?><div class="flash flash-success"><?= $success_msg ?></div><?php endif; ?>
        <?php if ($error_msg):   ?><div class="flash flash-error"><?= $error_msg ?></div><?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'out'): ?><div class="flash flash-success">تم تسجيل الخروج بنجاح</div><?php endif; ?>
        <form method="POST" action="?action=login">
            <div class="form-group"><label>البريد الإلكتروني</label><input type="email" name="email" required placeholder="your@email.com" autocomplete="email"></div>
            <div class="form-group"><label>كلمة السر</label><input type="password" name="password" required placeholder="••••••••" autocomplete="current-password"></div>
            <button type="submit" class="btn btn-primary btn-block">تسجيل الدخول</button>
        </form>
        <div class="link-row">حساب جديد؟ <a href="?action=register">سجّل الآن مجاناً</a></div>
    </div>
</div>
<?php endif; ?>

</body>
</html>
