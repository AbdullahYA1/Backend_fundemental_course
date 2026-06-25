<?php
// دوال المصادقة وإدارة المهام لمشروع مدير المهام
require_once 'config.php';

function auth(): ?array {
    return isset($_SESSION['user_id']) ? $_SESSION['user'] : null;
}

function require_auth(): void {
    if (!auth()) { header("Location: ?action=login"); exit; }
}

function redirect(string $url): never {
    header("Location: $url"); exit;
}

function flash(string $key, string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'][$key] = $msg; return null; }
    $val = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $val;
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function handle_auth(string $action): void {
    if ($action === 'logout') {
        session_destroy();
        redirect('?action=login&msg=out');
    }

    if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        $stmt = db()->prepare("SELECT * FROM users WHERE email = :e");
        $stmt->execute([':e' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user']    = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
            flash('success', "مرحباً {$user['name']}!");
            redirect('?action=dashboard');
        }

        flash('error', 'الإيميل أو كلمة السر غلط');
        redirect('?action=login');
    }

    if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $name     = e(trim($_POST['name']     ?? ''));
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');

        $errs = [];
        if (mb_strlen($name) < 2)                         $errs[] = 'الاسم قصير';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))   $errs[] = 'الإيميل غير صحيح';
        if (strlen($password) < 8)                        $errs[] = 'كلمة السر 8 أحرف على الأقل';
        if ($password !== $confirm)                        $errs[] = 'كلمتا السر غير متطابقتين';

        if (!$errs) {
            $chk = db()->prepare("SELECT id FROM users WHERE email = :e");
            $chk->execute([':e' => $email]);
            if ($chk->fetch()) $errs[] = 'هذا الإيميل مسجّل مسبقاً';
        }

        if ($errs) {
            flash('error', implode(' | ', $errs));
            redirect('?action=register');
        }

        $stmt = db()->prepare("INSERT INTO users (name, email, password) VALUES (:n,:e,:p)");
        $stmt->execute([':n' => $name, ':e' => $email, ':p' => password_hash($password, PASSWORD_DEFAULT)]);
        flash('success', 'تم إنشاء الحساب! سجّل دخولك.');
        redirect('?action=login');
    }
}

function handle_tasks(string $action): void {
    require_auth();
    $uid = auth()['id'];

    if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $title    = e(trim($_POST['title'] ?? ''));
        $desc     = e(trim($_POST['description'] ?? ''));
        $priority = $_POST['priority'] ?? 'medium';
        $due      = $_POST['due_date'] ?? null;

        if (!$title) { flash('error', 'العنوان مطلوب'); redirect('?action=dashboard'); }

        db()->prepare("INSERT INTO tasks (user_id,title,description,priority,due_date) VALUES (?,?,?,?,?)")
           ->execute([$uid, $title, $desc ?: null, $priority, $due ?: null]);

        flash('success', 'تمت إضافة المهمة');
        redirect('?action=dashboard');
    }

    if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id     = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if (!in_array($status, ['pending','in_progress','done'])) { flash('error', 'حالة غير صحيحة'); redirect('?action=dashboard'); }

        db()->prepare("UPDATE tasks SET status=? WHERE id=? AND user_id=?")->execute([$status, $id, $uid]);
        flash('success', 'تم تحديث الحالة');
        redirect('?action=dashboard');
    }

    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);
        db()->prepare("DELETE FROM tasks WHERE id=? AND user_id=?")->execute([$id, $uid]);
        flash('success', 'تم حذف المهمة');
        redirect('?action=dashboard');
    }

    if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id       = (int) ($_POST['id'] ?? 0);
        $title    = e(trim($_POST['title'] ?? ''));
        $desc     = e(trim($_POST['description'] ?? ''));
        $priority = $_POST['priority'] ?? 'medium';
        $status   = $_POST['status']   ?? 'pending';
        $due      = $_POST['due_date'] ?? null;

        if (!$title) { flash('error', 'العنوان مطلوب'); redirect('?action=dashboard'); }

        db()->prepare("UPDATE tasks SET title=?,description=?,priority=?,status=?,due_date=? WHERE id=? AND user_id=?")
           ->execute([$title, $desc ?: null, $priority, $status, $due ?: null, $id, $uid]);

        flash('success', 'تم تعديل المهمة');
        redirect('?action=dashboard');
    }
}

// API بصيغة JSON — نفس فكرة section6 بس مربوطة بحساب المستخدم
function handle_api(string $resource): never {
    header('Content-Type: application/json; charset=utf-8');

    if (!auth()) {
        http_response_code(401);
        echo json_encode(['error' => 'غير مسموح — سجّل دخولك أولاً'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $uid = auth()['id'];
    $method = $_SERVER['REQUEST_METHOD'];

    if ($resource === 'tasks') {
        if ($method === 'GET') {
            $stmt = db()->prepare("SELECT * FROM tasks WHERE user_id=? ORDER BY FIELD(priority,'high','medium','low'), created_at DESC");
            $stmt->execute([$uid]);
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }
        if ($method === 'POST') {
            $body  = json_decode(file_get_contents('php://input'), true) ?? [];
            $title = trim($body['title'] ?? '');
            if (!$title) { http_response_code(400); echo json_encode(['error' => 'العنوان مطلوب'], JSON_UNESCAPED_UNICODE); exit; }
            $stmt = db()->prepare("INSERT INTO tasks (user_id,title,description,priority) VALUES (?,?,?,?)");
            $stmt->execute([$uid, $title, $body['description'] ?? null, $body['priority'] ?? 'medium']);
            http_response_code(201);
            echo json_encode(['success' => true, 'message' => 'تمت الإضافة', 'id' => (int) db()->lastInsertId()], JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    if ($resource === 'stats') {
        $total    = db()->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=?"); $total->execute([$uid]);
        $done     = db()->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=? AND status='done'"); $done->execute([$uid]);
        $pending  = db()->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=? AND status='pending'"); $pending->execute([$uid]);
        $progress = db()->prepare("SELECT COUNT(*) FROM tasks WHERE user_id=? AND status='in_progress'"); $progress->execute([$uid]);

        echo json_encode([
            'success' => true,
            'data' => [
                'total'       => (int) $total->fetchColumn(),
                'done'        => (int) $done->fetchColumn(),
                'pending'     => (int) $pending->fetchColumn(),
                'in_progress' => (int) $progress->fetchColumn(),
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    http_response_code(404);
    echo json_encode(['error' => 'مورد غير موجود'], JSON_UNESCAPED_UNICODE);
    exit;
}
