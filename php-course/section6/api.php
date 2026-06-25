<?php
// ============================================================
// القسم 6 — الدروس 1-3: REST API بـ PHP
// الملف: api.php — يدعم GET وPOST
// ============================================================

// ===== SQL لإنشاء جدول المهام =====
/*
USE php_course;

CREATE TABLE IF NOT EXISTS tasks (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(200) NOT NULL,
    description TEXT,
    status      ENUM('pending','in_progress','done') DEFAULT 'pending',
    priority    ENUM('low','medium','high') DEFAULT 'medium',
    user_id     INT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO tasks (title, description, status, priority) VALUES
('تعلم PHP الأساسيات',      'الدروس 1-5 من القسم 2',   'done',        'high'),
('بناء فورم التواصل',       'مشروع القسم 3',             'done',        'medium'),
('ربط قاعدة البيانات',      'دفتر العناوين كامل',        'in_progress', 'high'),
('إنشاء نظام التسجيل',     'صفحات Login و Register',   'pending',     'high'),
('بناء أول API',            'مشروع القسم 6',             'pending',     'medium');
*/

// ============================================================
// إعدادات الـ API
// ============================================================

// تفعيل CORS (للسماح لتطبيقات أخرى ترسل طلبات)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// معالجة طلب OPTIONS (Preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ============================================================
// دوال مساعدة
// ============================================================

// إرسال استجابة JSON
function api_response(mixed $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// إرسال خطأ
function api_error(string $message, int $status = 400): never {
    api_response(['success' => false, 'error' => $message], $status);
}

// اتصال قاعدة البيانات
function get_api_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=localhost;dbname=php_course;charset=utf8mb4",
                "root", "",
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            api_error("فشل الاتصال بقاعدة البيانات", 500);
        }
    }
    return $pdo;
}

// قراءة بيانات الـ Request Body (لـ POST/PUT)
function get_request_body(): array {
    $body = file_get_contents('php://input');
    return json_decode($body, true) ?? [];
}

// ============================================================
// Router — توجيه الطلبات
// ============================================================

$method   = $_SERVER['REQUEST_METHOD'];
$endpoint = $_GET['endpoint'] ?? 'tasks';
$id       = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : null;

// مثال على الروابط:
// GET    api.php?endpoint=tasks         → جلب كل المهام
// GET    api.php?endpoint=tasks&id=1    → جلب مهمة واحدة
// POST   api.php?endpoint=tasks         → إضافة مهمة
// PUT    api.php?endpoint=tasks&id=1    → تعديل مهمة
// DELETE api.php?endpoint=tasks&id=1   → حذف مهمة
// GET    api.php?endpoint=stats         → إحصائيات

switch ($endpoint) {

    case 'tasks':
        handle_tasks($method, $id);
        break;

    case 'stats':
        handle_stats($method);
        break;

    case 'health':
        api_response(['status' => 'ok', 'message' => 'الـ API يعمل بشكل مثالي ✅', 'time' => date('Y-m-d H:i:s')]);
        break;

    default:
        api_error("الـ endpoint '$endpoint' غير موجود", 404);
}

// ============================================================
// معالجة طلبات المهام
// ============================================================

function handle_tasks(string $method, ?int $id): never {
    switch ($method) {

        case 'GET':
            if ($id) {
                get_single_task($id);
            } else {
                get_all_tasks();
            }
            break;

        case 'POST':
            create_task();
            break;

        case 'PUT':
            if (!$id) api_error("يجب تحديد id المهمة في الرابط");
            update_task($id);
            break;

        case 'DELETE':
            if (!$id) api_error("يجب تحديد id المهمة في الرابط");
            delete_task($id);
            break;

        default:
            api_error("الطريقة '$method' غير مدعومة", 405);
    }
}

// === GET — جلب كل المهام ===
function get_all_tasks(): never {
    $pdo    = get_api_db();
    $status = $_GET['status']   ?? null;
    $search = $_GET['search']   ?? null;
    $limit  = min((int) ($_GET['limit'] ?? 20), 100); // حد أقصى 100
    $page   = max(1, (int) ($_GET['page'] ?? 1));
    $offset = ($page - 1) * $limit;

    $where  = [];
    $params = [];

    if ($status) {
        $allowed = ['pending', 'in_progress', 'done'];
        if (!in_array($status, $allowed)) api_error("الحالة غير صحيحة: " . implode(', ', $allowed));
        $where[]           = "status = :status";
        $params[':status'] = $status;
    }

    if ($search) {
        $where[]           = "(title LIKE :search OR description LIKE :search2)";
        $params[':search']  = "%$search%";
        $params[':search2'] = "%$search%";
    }

    $where_sql = $where ? "WHERE " . implode(" AND ", $where) : "";

    // إجمالي العدد
    $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM tasks $where_sql");
    $count_stmt->execute($params);
    $total = (int) $count_stmt->fetchColumn();

    // البيانات مع Pagination
    $stmt = $pdo->prepare("SELECT * FROM tasks $where_sql ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $tasks = $stmt->fetchAll();

    api_response([
        'success' => true,
        'data'    => $tasks,
        'meta'    => [
            'total'        => $total,
            'page'         => $page,
            'per_page'     => $limit,
            'total_pages'  => (int) ceil($total / $limit),
        ],
    ]);
}

// === GET — جلب مهمة واحدة ===
function get_single_task(int $id): never {
    $pdo  = get_api_db();
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $task = $stmt->fetch();

    if (!$task) api_error("المهمة رقم $id غير موجودة", 404);

    api_response(['success' => true, 'data' => $task]);
}

// === POST — إضافة مهمة جديدة ===
function create_task(): never {
    $body = get_request_body();

    // التحقق من البيانات
    $title = trim($body['title'] ?? '');
    if (empty($title))          api_error("عنوان المهمة مطلوب");
    if (mb_strlen($title) > 200) api_error("العنوان أطول من 200 حرف");

    $description = trim($body['description'] ?? '') ?: null;
    $status      = $body['status']   ?? 'pending';
    $priority    = $body['priority'] ?? 'medium';

    $valid_statuses  = ['pending', 'in_progress', 'done'];
    $valid_priorities = ['low', 'medium', 'high'];

    if (!in_array($status,   $valid_statuses))  api_error("الحالة غير صحيحة");
    if (!in_array($priority, $valid_priorities)) api_error("الأولوية غير صحيحة");

    $pdo  = get_api_db();
    $stmt = $pdo->prepare("
        INSERT INTO tasks (title, description, status, priority)
        VALUES (:title, :description, :status, :priority)
    ");
    $stmt->execute([
        ':title'       => $title,
        ':description' => $description,
        ':status'      => $status,
        ':priority'    => $priority,
    ]);

    $new_id = (int) $pdo->lastInsertId();
    $new_task = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
    $new_task->execute([':id' => $new_id]);

    api_response([
        'success' => true,
        'message' => 'تم إضافة المهمة بنجاح ✅',
        'data'    => $new_task->fetch(),
    ], 201);
}

// === PUT — تعديل مهمة ===
function update_task(int $id): never {
    $pdo  = get_api_db();
    $body = get_request_body();

    // تحقق إن المهمة موجودة
    $check = $pdo->prepare("SELECT id FROM tasks WHERE id = :id");
    $check->execute([':id' => $id]);
    if (!$check->fetch()) api_error("المهمة رقم $id غير موجودة", 404);

    $fields  = [];
    $params  = [':id' => $id];

    if (isset($body['title'])) {
        $title = trim($body['title']);
        if (empty($title)) api_error("العنوان لا يمكن أن يكون فارغاً");
        $fields[]         = "title = :title";
        $params[':title'] = $title;
    }
    if (isset($body['description'])) {
        $fields[]               = "description = :description";
        $params[':description'] = $body['description'] ?: null;
    }
    if (isset($body['status'])) {
        if (!in_array($body['status'], ['pending','in_progress','done'])) api_error("الحالة غير صحيحة");
        $fields[]          = "status = :status";
        $params[':status'] = $body['status'];
    }
    if (isset($body['priority'])) {
        if (!in_array($body['priority'], ['low','medium','high'])) api_error("الأولوية غير صحيحة");
        $fields[]            = "priority = :priority";
        $params[':priority'] = $body['priority'];
    }

    if (empty($fields)) api_error("لا توجد بيانات للتعديل");

    $pdo->prepare("UPDATE tasks SET " . implode(', ', $fields) . " WHERE id = :id")->execute($params);

    $updated = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
    $updated->execute([':id' => $id]);

    api_response(['success' => true, 'message' => 'تم التحديث بنجاح ✅', 'data' => $updated->fetch()]);
}

// === DELETE — حذف مهمة ===
function delete_task(int $id): never {
    $pdo  = get_api_db();
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) api_error("المهمة رقم $id غير موجودة", 404);

    api_response(['success' => true, 'message' => "تم حذف المهمة رقم $id بنجاح 🗑️"]);
}

// === GET — إحصائيات ===
function handle_stats(string $method): never {
    if ($method !== 'GET') api_error("هذا الـ endpoint يدعم GET فقط", 405);

    $pdo = get_api_db();

    $total     = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
    $by_status = $pdo->query("SELECT status, COUNT(*) as count FROM tasks GROUP BY status")->fetchAll();
    $by_priority = $pdo->query("SELECT priority, COUNT(*) as count FROM tasks GROUP BY priority")->fetchAll();
    $recent    = $pdo->query("SELECT title, status, created_at FROM tasks ORDER BY created_at DESC LIMIT 5")->fetchAll();

    api_response([
        'success' => true,
        'data'    => [
            'total_tasks'    => (int) $total,
            'by_status'      => $by_status,
            'by_priority'    => $by_priority,
            'recent_tasks'   => $recent,
        ],
    ]);
}
