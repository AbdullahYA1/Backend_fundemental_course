<?php
// ============================================================
// القسم 2 — الدرس 2: الشروط
// الفيديو: if / elseif / else / switch
// ============================================================

echo "<h2>🔀 الشروط في PHP</h2>";

// ===== if بسيطة =====
$score = 78;

echo "<h3>مثال 1 — درجة الطالب:</h3>";

if ($score >= 90) {
    echo "<p>🏆 ممتاز! درجتك: $score</p>";
} elseif ($score >= 80) {
    echo "<p>✅ جيد جداً! درجتك: $score</p>";
} elseif ($score >= 70) {
    echo "<p>👍 جيد! درجتك: $score</p>";
} elseif ($score >= 60) {
    echo "<p>⚠️ مقبول! درجتك: $score</p>";
} else {
    echo "<p>❌ راسب! درجتك: $score</p>";
}

// ===== معاملات المقارنة =====
echo "<h3>معاملات المقارنة:</h3>";
$a = 10;
$b = "10";

echo "<p>10 == '10'  → " . var_export($a == $b, true)  . " (يقارن القيمة فقط)</p>";
echo "<p>10 === '10' → " . var_export($a === $b, true) . " (يقارن القيمة والنوع)</p>";
echo "<p>10 != 5     → " . var_export(10 != 5, true)   . "</p>";
echo "<p>10 > 5      → " . var_export(10 > 5, true)    . "</p>";
echo "<p>10 <= 10    → " . var_export(10 <= 10, true)  . "</p>";

// ===== معاملات منطقية =====
echo "<h3>المعاملات المنطقية:</h3>";
$age      = 20;
$has_id   = true;

// AND — الاثنين لازم يكونوا صح
if ($age >= 18 && $has_id) {
    echo "<p>✅ مسموح بالدخول (عمره كافي ومعه بطاقة)</p>";
}

// OR — واحد يكفي
$is_admin = false;
$is_owner = true;
if ($is_admin || $is_owner) {
    echo "<p>✅ يملك صلاحيات إدارية</p>";
}

// NOT — عكس الشرط
$is_banned = false;
if (!$is_banned) {
    echo "<p>✅ المستخدم غير محظور</p>";
}

// ===== switch =====
echo "<h3>مثال 2 — switch لأيام الأسبوع:</h3>";
$day = date('N'); // 1=الاثنين ... 7=الأحد

switch ($day) {
    case 1: echo "<p>اليوم: الاثنين — بداية الأسبوع 💪</p>"; break;
    case 2: echo "<p>اليوم: الثلاثاء</p>"; break;
    case 3: echo "<p>اليوم: الأربعاء — نص الأسبوع 🎯</p>"; break;
    case 4: echo "<p>اليوم: الخميس</p>"; break;
    case 5: echo "<p>اليوم: الجمعة — قرب الويكند 🙌</p>"; break;
    case 6: echo "<p>اليوم: السبت — إجازة 🎉</p>"; break;
    case 7: echo "<p>اليوم: الأحد — إجازة 😴</p>"; break;
    default: echo "<p>يوم غير معروف</p>";
}

// ===== Ternary — شرط في سطر واحد =====
echo "<h3>الشرط المختصر (Ternary):</h3>";
$points = 120;
$status = ($points >= 100) ? "عضو ذهبي 🥇" : "عضو عادي";
echo "<p>الحالة: $status</p>";

// ===== match (PHP 8+) =====
echo "<h3>match — أنظف من switch (PHP 8):</h3>";
$lang = "PHP";
$description = match($lang) {
    "PHP"        => "لغة الباك اند الأكثر انتشاراً",
    "JavaScript" => "لغة الفرونت اند الأساسية",
    "Python"     => "لغة الذكاء الاصطناعي",
    default      => "لغة برمجة"
};
echo "<p>$lang: $description</p>";
?>
