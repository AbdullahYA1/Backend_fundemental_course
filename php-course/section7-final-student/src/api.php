<?php

function handle_api(PDO $pdo, string $resource): never
{
    header('Content-Type: application/json; charset=utf-8');

    $user = auth();
    if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'يجب تسجيل الدخول.']);
        exit;
    }

    $userId = (int) $user['id'];

    if ($resource === 'tasks') {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY FIELD(priority,'high','medium','low'), created_at DESC");
            $stmt->execute([$userId]);
            echo json_encode(['success' => true, 'data' => $stmt->fetchAll()], JSON_PRETTY_PRINT);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $body = json_decode(file_get_contents('php://input'), true) ?: [];
            $title = trim($body['title'] ?? '');

            if ($title === '') {
                http_response_code(400);
                echo json_encode(['error' => 'العنوان مطلوب.']);
                exit;
            }

            $stmt = $pdo->prepare('INSERT INTO tasks (user_id, title, description, priority) VALUES (?, ?, ?, ?)');
            $stmt->execute([$userId, $title, $body['description'] ?? null, $body['priority'] ?? 'medium']);

            http_response_code(201);
            echo json_encode(['success' => true, 'id' => (int) $pdo->lastInsertId()]);
            exit;
        }
    }

    if ($resource === 'stats') {
        $stmt = $pdo->prepare('SELECT status, COUNT(*) AS count FROM tasks WHERE user_id = ? GROUP BY status');
        $stmt->execute([$userId]);

        $stats = ['pending' => 0, 'in_progress' => 0, 'done' => 0, 'total' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $stats[$row['status']] = (int) $row['count'];
            $stats['total'] += (int) $row['count'];
        }

        echo json_encode(['success' => true, 'data' => $stats], JSON_PRETTY_PRINT);
        exit;
    }

    http_response_code(404);
    echo json_encode(['error' => 'المورد غير موجود.']);
    exit;
}
