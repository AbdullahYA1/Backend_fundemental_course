<?php
// القسم 7 — دوال المشروع النهائي
require_once 'config.php';

function get_tasks(string $user): array {
    $stmt = db()->prepare("SELECT * FROM tasks WHERE user = ? ORDER BY done, created_at DESC");
    $stmt->execute([$user]);
    return $stmt->fetchAll();
}

function add_task(string $user, string $title): void {
    db()->prepare("INSERT INTO tasks (user, title) VALUES (?, ?)")->execute([$user, $title]);
}

function toggle_task(int $id, string $user): void {
    db()->prepare("UPDATE tasks SET done = 1 - done WHERE id = ? AND user = ?")->execute([$id, $user]);
}

function delete_task(int $id, string $user): void {
    db()->prepare("DELETE FROM tasks WHERE id = ? AND user = ?")->execute([$id, $user]);
}
