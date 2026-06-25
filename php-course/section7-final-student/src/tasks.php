<?php

function handle_tasks_action(PDO $pdo, array $config, string $action): void
{
    // TODO: عالج create و update_status و edit و delete.
    //
    // المطلوب:
    // - استدعِ require_auth() أولاً
    // - استخدم auth()['id'] كمالك لكل التعديلات على المهام
    // - تحقق أن id المهمة عدد صحيح (integer)
    // - تحقق من status و priority باستخدام $config['task']
    // - لا تعدّل/تحذف أبداً مهام يملكها مستخدم آخر
    // - استخدم flash() و redirect('?action=dashboard') بعد كل إجراء POST
}

function get_dashboard_data(PDO $pdo, array $config, int $userId, array $query): array
{
    $filter = $query['filter'] ?? 'all';
    $sort = $query['sort'] ?? 'priority';
    $editId = isset($query['edit_id']) ? (int) $query['edit_id'] : null;

    if (!in_array($filter, $config['task']['statuses'], true)) {
        $filter = 'all';
    }

    if (!in_array($sort, $config['task']['sorts'], true)) {
        $sort = 'priority';
    }

    $where = 'WHERE user_id = :user_id';
    $params = [':user_id' => $userId];

    if ($filter !== 'all') {
        $where .= ' AND status = :status';
        $params[':status'] = $filter;
    }

    $orders = [
        'priority' => "FIELD(priority,'high','medium','low'), created_at DESC",
        'date' => 'created_at DESC',
        'title' => 'title ASC',
        'status' => "FIELD(status,'in_progress','pending','done')",
    ];

    $stmt = $pdo->prepare("SELECT * FROM tasks $where ORDER BY {$orders[$sort]}");
    $stmt->execute($params);
    $tasks = $stmt->fetchAll();

    $stats = ['pending' => 0, 'in_progress' => 0, 'done' => 0, 'total' => 0];
    $statsStmt = $pdo->prepare('SELECT status, COUNT(*) AS count FROM tasks WHERE user_id = ? GROUP BY status');
    $statsStmt->execute([$userId]);
    foreach ($statsStmt->fetchAll() as $row) {
        $stats[$row['status']] = (int) $row['count'];
        $stats['total'] += (int) $row['count'];
    }

    $editTask = null;
    if ($editId) {
        $editStmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ? AND user_id = ?');
        $editStmt->execute([$editId, $userId]);
        $editTask = $editStmt->fetch() ?: null;
    }

    return [
        'filter' => $filter,
        'sort' => $sort,
        'tasks' => $tasks,
        'stats' => $stats,
        'edit_task' => $editTask,
    ];
}
