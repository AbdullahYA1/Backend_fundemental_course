<?php

function create_contact(PDO $pdo, string $name, string $phone, ?string $email = null, ?string $city = null, ?string $notes = null): int
{
    // TODO: أضف جهة تواصل جديدة في قاعدة البيانات ورجّع رقمها (id) الجديد.
    return 0;
}

function get_all_contacts(PDO $pdo, array $allowedSorts, string $sort = 'name', string $search = ''): array
{
    // TODO: رجّع كل جهات التواصل.
    //
    // المطلوب:
    // - الترتيب يكون فقط على القيم الموجودة في $allowedSorts
    // - إذا $search مش فاضية، ابحث في الاسم أو الهاتف أو الإيميل
    // - استخدم Prepared Statements لقيم البحث
    return [];
}

function get_contact(PDO $pdo, int $id): array|false
{
    // TODO: رجّع جهة تواصل واحدة حسب id، أو false إذا غير موجودة.
    return false;
}

function update_contact(PDO $pdo, int $id, string $name, string $phone, ?string $email = null, ?string $city = null, ?string $notes = null): bool
{
    // TODO: عدّل جهة تواصل واحدة حسب id.
    return false;
}

function delete_contact(PDO $pdo, int $id): bool
{
    // TODO: حذف جهة تواصل واحدة حسب id.
    return false;
}

function get_stats(PDO $pdo): array
{
    // TODO: رجّع:
    // [
    //     'total' => عدد جهات التواصل,
    //     'cities' => صفوف مجمّعة حسب المدينة فيها city و count
    // ]
    return ['total' => 0, 'cities' => []];
}
