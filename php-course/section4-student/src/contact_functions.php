<?php
// القسم 4 — TODO: نفّذ دوال قاعدة البيانات

function get_notes(): array
{
    // المطلوب: رجّع كل الملاحظات مرتّبة من الأحدث للأقدم
    //
    // تلميح: SELECT * FROM notes ORDER BY created_at DESC

    return [];
}

function add_note(string $name, string $note): void
{
    // المطلوب: أضف ملاحظة جديدة في جدول notes
    //
    // تلميح: INSERT INTO notes (name, note) VALUES (?, ?)
}

function delete_note(int $id): void
{
    // المطلوب: احذف الملاحظة التي id تساوي $id
    //
    // تلميح: DELETE FROM notes WHERE id = ?
}
