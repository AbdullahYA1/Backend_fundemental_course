<?php
// دوال CRUD لجهات التواصل — إنشاء / قراءة / تعديل / حذف
require_once 'config.php';

function create_contact(string $name, string $phone, string $email = null, string $city = null, string $notes = null): int {
    $pdo  = get_db();
    $stmt = $pdo->prepare("
        INSERT INTO contacts (name, phone, email, city, notes)
        VALUES (:name, :phone, :email, :city, :notes)
    ");
    // Prepared Statements = الحماية من SQL Injection
    $stmt->execute([
        ':name'  => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':city'  => $city,
        ':notes' => $notes,
    ]);
    return (int) $pdo->lastInsertId();
}

function get_all_contacts(string $sort = 'name', string $search = ''): array {
    $pdo = get_db();

    $allowed_sorts = ['name', 'city', 'created_at'];
    if (!in_array($sort, $allowed_sorts)) $sort = 'name';

    $sql    = "SELECT * FROM contacts";
    $params = [];

    if (!empty($search)) {
        $sql    .= " WHERE name LIKE :search OR phone LIKE :search2 OR email LIKE :search3";
        $params  = [':search' => "%$search%", ':search2' => "%$search%", ':search3' => "%$search%"];
    }

    $sql .= " ORDER BY $sort ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function get_contact(int $id): array|false {
    $pdo  = get_db();
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function update_contact(int $id, string $name, string $phone, string $email = null, string $city = null, string $notes = null): bool {
    $pdo  = get_db();
    $stmt = $pdo->prepare("
        UPDATE contacts
        SET name = :name, phone = :phone, email = :email, city = :city, notes = :notes
        WHERE id = :id
    ");
    return $stmt->execute([
        ':id'    => $id,
        ':name'  => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':city'  => $city,
        ':notes' => $notes,
    ]);
}

function delete_contact(int $id): bool {
    $pdo  = get_db();
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}

function get_stats(): array {
    $pdo    = get_db();
    $total  = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $cities = $pdo->query("SELECT city, COUNT(*) as count FROM contacts WHERE city IS NOT NULL GROUP BY city ORDER BY count DESC")->fetchAll();
    return ['total' => $total, 'cities' => $cities];
}

// ===== الدرس 5: SQL Injection — الثغرة الخطيرة =====
/*
كود خطير — لا تستخدمه أبداً:
$name = $_GET['name']; // المستخدم يكتب: ' OR '1'='1
$result = $pdo->query("SELECT * FROM contacts WHERE name = '$name'");
// الاستعلام يصير: SELECT * FROM contacts WHERE name = '' OR '1'='1'
// النتيجة: يجلب كل البيانات!

الحل: Prepared Statements (اللي استخدمناها فوق)
$stmt = $pdo->prepare("SELECT * FROM contacts WHERE name = :name");
$stmt->execute([':name' => $name]);
// PHP تعامل القيمة كبيانات مو كجزء من الكود
*/
