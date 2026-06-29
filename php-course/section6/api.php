<?php
// القسم 6 — REST API بسيطة

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$method = $_SERVER['REQUEST_METHOD'];

// بيانات ثابتة للتعليم (بدل قاعدة بيانات)
$tasks = [
    ['id' => 1, 'title' => 'تعلم PHP',          'done' => true],
    ['id' => 2, 'title' => 'بناء نموذج',        'done' => true],
    ['id' => 3, 'title' => 'ربط قاعدة البيانات', 'done' => false],
    ['id' => 4, 'title' => 'بناء API',           'done' => false],
];

// GET — جلب كل المهام
if ($method === 'GET') {
    echo json_encode([
        'success' => true,
        'count'   => count($tasks),
        'data'    => $tasks,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// POST — إرسال مهمة جديدة
} elseif ($method === 'POST') {
    $body  = json_decode(file_get_contents('php://input'), true) ?? [];
    $title = trim($body['title'] ?? '');

    if (empty($title)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'العنوان مطلوب'], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'تم استلام المهمة!',
            'data'    => ['id' => 5, 'title' => $title, 'done' => false],
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'استخدم GET أو POST فقط'], JSON_UNESCAPED_UNICODE);
}
