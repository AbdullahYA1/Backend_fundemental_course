<?php
// القسم 7 — TODO: نفّذ دوال قائمة المهام

function get_tasks(string $user): array
{
    // المطلوب: رجّع مهام المستخدم
    // مرتّبة: غير المكتملة (done=0) أولاً، ثم الأحدث
    //
    // تلميح: SELECT * FROM tasks WHERE user = ? ORDER BY done, created_at DESC

    return [];
}

function add_task(string $user, string $title): void
{
    // المطلوب: أضف مهمة جديدة في جدول tasks
    //
    // تلميح: INSERT INTO tasks (user, title) VALUES (?, ?)
}

function toggle_task(int $id, string $user): void
{
    // المطلوب: اعكس قيمة done للمهمة (0→1 أو 1→0)
    // تأكد أن المهمة تبع المستخدم الصح
    //
    // تلميح: UPDATE tasks SET done = 1 - done WHERE id = ? AND user = ?
}

function delete_task(int $id, string $user): void
{
    // المطلوب: احذف المهمة
    // تأكد أن المهمة تبع المستخدم الصح
    //
    // تلميح: DELETE FROM tasks WHERE id = ? AND user = ?
}
