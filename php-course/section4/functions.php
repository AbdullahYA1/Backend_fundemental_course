<?php
// القسم 4 — دوال قاعدة البيانات (CRUD)
require_once 'config.php';

function get_notes(): array {
    return get_db()->query("SELECT * FROM notes ORDER BY created_at DESC")->fetchAll();
}

function add_note(string $name, string $note): void {
    get_db()->prepare("INSERT INTO notes (name, note) VALUES (?, ?)")->execute([$name, $note]);
}

function delete_note(int $id): void {
    get_db()->prepare("DELETE FROM notes WHERE id = ?")->execute([$id]);
}
