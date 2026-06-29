<?php
// ============================================================
// القسم 1 — الدرس 4: الحلقات
// الفيديو: for / while / foreach / do-while
// ============================================================

echo "<h2>🔁 الحلقات في PHP</h2>";

// ===== for — عندك عدد محدد =====
echo "<h3>حلقة for:</h3>";
for ($i = 1; $i <= 5; $i++) {
    echo "<p>الطالب رقم $i</p>";
}

// for عكسي
echo "<p>العد تنازلياً: ";
for ($i = 5; $i >= 1; $i--) {
    echo "$i ";
}
echo "</p>";

// ===== while — طالما الشرط صح =====
echo "<h3>حلقة while:</h3>";
$balance = 1000;
$count   = 0;
while ($balance > 100) {
    $balance -= 300;
    $count++;
}
echo "<p>سحبت $count مرة، الرصيد المتبقي: $balance ريال</p>";

// ===== do-while — تنفّذ مرة على الأقل =====
echo "<h3>حلقة do-while:</h3>";
$num = 1;
do {
    echo "<p>الرقم: $num</p>";
    $num++;
} while ($num <= 3);

// ===== foreach — للمصفوفات =====
echo "<h3>حلقة foreach:</h3>";
$cities = ["الرياض", "جدة", "الدمام", "مكة", "المدينة"];
foreach ($cities as $index => $city) {
    echo "<p>" . ($index + 1) . ". $city</p>";
}

// break و continue
echo "<h3>break و continue:</h3>";
for ($i = 1; $i <= 10; $i++) {
    if ($i == 4) continue; // تخطّى 4
    if ($i == 7) break;    // وقف عند 7
    echo "$i ";
}
echo "<br>";

// ============================================================
// القسم 1 — الدرس 4 (تابع): الدوال (Functions)
// الفيديو: تعريف الدوال، المعاملات، القيم المُرجعة
// ============================================================

echo "<hr><h2>⚙️ الدوال (Functions)</h2>";

// ===== دالة بسيطة =====
function greet(string $name): string {
    return "مرحباً $name! 👋";
}
echo "<p>" . greet("أحمد") . "</p>";
echo "<p>" . greet("سارة") . "</p>";

// ===== دالة بقيمة افتراضية =====
function make_coffee(string $type = "كابتشينو", int $shots = 2): string {
    return "☕ جهّزت لك $type بـ $shots شوت إسبريسو";
}
echo "<p>" . make_coffee() . "</p>";
echo "<p>" . make_coffee("لاتيه", 3) . "</p>";

// ===== دالة تحسب الخصم =====
function calculate_discount(float $price, float $discount_percent): array {
    $discount_amount = $price * ($discount_percent / 100);
    $final_price     = $price - $discount_amount;
    return [
        'original'   => $price,
        'discount'   => $discount_amount,
        'final'      => round($final_price, 2),
    ];
}

$result = calculate_discount(500, 20);
echo "<p>السعر الأصلي: {$result['original']} ريال</p>";
echo "<p>قيمة الخصم: {$result['discount']} ريال</p>";
echo "<p>السعر النهائي: {$result['final']} ريال</p>";

// ===== دالة مجهولة (Anonymous Function) =====
$square = function(int $n): int {
    return $n * $n;
};
echo "<p>مربع 7 = " . $square(7) . "</p>";

// ===== Arrow Function (PHP 7.4+) =====
$cube = fn($n) => $n * $n * $n;
echo "<p>مكعب 3 = " . $cube(3) . "</p>";

// ============================================================
// القسم 1 — الدرس 4 (تابع): المصفوفات (Arrays)
// الفيديو: Indexed / Associative / Multidimensional
// ============================================================

echo "<hr><h2>📚 المصفوفات (Arrays)</h2>";

// ===== مصفوفة مرقّمة =====
$fruits = ["تفاح", "موز", "برتقال", "مانجو"];
echo "<h3>مصفوفة مرقّمة:</h3>";
echo "<p>أول فاكهة: " . $fruits[0] . "</p>";
echo "<p>عدد الفواكه: " . count($fruits) . "</p>";

// إضافة وحذف
$fruits[] = "عنب";           // إضافة للآخر
array_push($fruits, "تمر"); // إضافة للآخر
array_unshift($fruits, "رمان"); // إضافة للأول
$removed = array_pop($fruits);  // حذف من الآخر

echo "<p>بعد التعديلات: " . implode(" | ", $fruits) . "</p>";
echo "<p>اللي حُذف: $removed</p>";

// ===== مصفوفة ترابطية (Associative) =====
echo "<h3>مصفوفة ترابطية:</h3>";
$student = [
    'name'    => 'أحمد محمد',
    'age'     => 22,
    'major'   => 'علوم الحاسب',
    'gpa'     => 3.8,
    'active'  => true,
];

foreach ($student as $key => $value) {
    $display = is_bool($value) ? ($value ? 'نعم' : 'لا') : $value;
    echo "<p><b>$key:</b> $display</p>";
}

// ===== مصفوفة متعددة الأبعاد =====
echo "<h3>مصفوفة متعددة الأبعاد:</h3>";
$students = [
    ['name' => 'أحمد',  'score' => 90],
    ['name' => 'سارة',  'score' => 85],
    ['name' => 'خالد',  'score' => 78],
    ['name' => 'نورة',  'score' => 95],
];

foreach ($students as $i => $s) {
    $rank = $i + 1;
    echo "<p>#$rank — {$s['name']}: {$s['score']} درجة</p>";
}

// ترتيب حسب الدرجة تنازلياً
usort($students, fn($a, $b) => $b['score'] - $a['score']);
echo "<p>🏆 الأول: " . $students[0]['name'] . " بدرجة " . $students[0]['score'] . "</p>";

// ===== دوال مفيدة للمصفوفات =====
echo "<h3>دوال المصفوفات الأكثر استخداماً:</h3>";
$numbers = [3, 1, 4, 1, 5, 9, 2, 6, 5, 3];

echo "<p>المجموع: "         . array_sum($numbers) . "</p>";
echo "<p>المتوسط: "         . (array_sum($numbers) / count($numbers)) . "</p>";
echo "<p>الأكبر: "          . max($numbers) . "</p>";
echo "<p>الأصغر: "          . min($numbers) . "</p>";

$unique = array_unique($numbers);
sort($unique);
echo "<p>بدون تكرار مرتّبة: " . implode(", ", $unique) . "</p>";

// فلترة — الأرقام الأكبر من 4
$big = array_filter($numbers, fn($n) => $n > 4);
echo "<p>الأرقام > 4: " . implode(", ", $big) . "</p>";

// تحويل — ضرب كل رقم في 2
$doubled = array_map(fn($n) => $n * 2, $numbers);
echo "<p>مضروبة في 2: " . implode(", ", $doubled) . "</p>";

// ============================================================
// مشروع القسم 2 — حاسبة PHP الكاملة
// ============================================================

echo "<hr><h2>🛠️ مشروع القسم 2 — الحاسبة الكاملة</h2>";

function add(float $a, float $b): float      { return $a + $b; }
function subtract(float $a, float $b): float { return $a - $b; }
function multiply(float $a, float $b): float { return $a * $b; }
function divide(float $a, float $b): string|float {
    if ($b == 0) return "❌ لا يمكن القسمة على صفر!";
    return $a / $b;
}
function power(float $base, float $exp): float { return $base ** $exp; }
function percentage(float $value, float $total): string {
    if ($total == 0) return "❌ الإجمالي لا يمكن أن يكون صفر!";
    return round(($value / $total) * 100, 2) . "%";
}

// اختبار الحاسبة
$tests = [
    ["10 + 5",    add(10, 5)],
    ["20 - 8",    subtract(20, 8)],
    ["6 × 7",     multiply(6, 7)],
    ["15 ÷ 3",    divide(15, 3)],
    ["10 ÷ 0",    divide(10, 0)],
    ["2 ^ 10",    power(2, 10)],
    ["30 من 200", percentage(30, 200)],
];

echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
echo "<tr style='background:#f0f0f0'><th>العملية</th><th>الناتج</th></tr>";
foreach ($tests as [$label, $result]) {
    echo "<tr><td>$label</td><td>$result</td></tr>";
}
echo "</table>";
?>
