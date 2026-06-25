<?php
// ============================================================
// القسم 1 — الدرس 4 + مشروع القسم: صفحة ترحيب ديناميكية
// الفيديو: أول ملف PHP حقيقي
// ============================================================

date_default_timezone_set('Asia/Riyadh');

// ===== المتغيرات =====
$name    = "عبدالله";      // String — نص
$age     = 25;             // Integer — رقم صحيح
$height  = 1.75;           // Float — رقم عشري
$is_dev  = true;           // Boolean — صح أو غلط

// ===== منطق ذكي حسب الوقت =====
$hour = (int) date('H');

if ($hour >= 5 && $hour < 12) {
    $greeting = "صباح الخير ☀️";
    $bg_color = "#FFF9C4"; // أصفر فاتح
} elseif ($hour >= 12 && $hour < 17) {
    $greeting = "مساء الخير 🌤️";
    $bg_color = "#E3F2FD"; // أزرق فاتح
} elseif ($hour >= 17 && $hour < 21) {
    $greeting = "مساء النور 🌅";
    $bg_color = "#FFE0B2"; // برتقالي فاتح
} else {
    $greeting = "الله يسعد ليلتك 🌙";
    $bg_color = "#E8EAF6"; // بنفسجي فاتح
}

// ===== دالة لحساب سنة الميلاد =====
function birth_year(int $age): int {
    return (int) date('Y') - $age;
}

// ===== دالة تشيك إذا عمره زوجي أو فردي =====
function age_type(int $age): string {
    return ($age % 2 === 0) ? "زوجي" : "فردي";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>صفحة الترحيب</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: <?= $bg_color ?>;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }
        h1 { color: #333; font-size: 28px; }
        .info { background: #f5f5f5; border-radius: 8px; padding: 16px; margin: 16px 0; text-align: right; }
        .info p { margin: 8px 0; }
        .badge {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
        }
        .time { color: #888; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h1><?= $greeting ?></h1>
    <h2><?= $name ?> 👋</h2>

    <div class="info">
        <p>📅 <b>العمر:</b> <?= $age ?> سنة (<?= age_type($age) ?>)</p>
        <p>🎂 <b>سنة الميلاد:</b> <?= birth_year($age) ?></p>
        <p>📏 <b>الطول:</b> <?= $height ?> متر</p>
        <p>💻 <b>مطور؟</b>
            <?php if ($is_dev): ?>
                <span class="badge">نعم ✅</span>
            <?php else: ?>
                <span class="badge" style="background:#f44336;">لا ❌</span>
            <?php endif; ?>
        </p>
    </div>

    <p class="time">⏰ الوقت الآن: <?= date('h:i A') ?></p>
    <p class="time">📆 اليوم: <?= date('Y/m/d') ?></p>
</div>
</body>
</html>
