<?php
// ============================================================
// القسم 1 — الدرس 2: المتغيرات وأنواع البيانات
// الفيديو: String, Integer, Float, Boolean, Null
// ============================================================

echo "<h2>📦 أنواع البيانات في PHP</h2>";

// ===== String — النصوص =====
$first_name = "أحمد";
$last_name  = 'العمري';
$full_name  = $first_name . " " . $last_name; // الدمج بـ نقطة .

echo "<h3>النصوص (String):</h3>";
echo "<p>الاسم الأول: $first_name</p>";
echo "<p>الاسم الكامل: $full_name</p>";
echo "<p>عدد الحروف: " . mb_strlen($full_name, 'UTF-8') . "</p>"; // mb_ للعربي
echo "<p>بالأحرف الكبيرة: " . strtoupper("hello world") . "</p>";
echo "<p>بدون فراغات زيادة: '" . trim("  مرحبا  ") . "'</p>";

// ===== Integer — الأرقام الصحيحة =====
$age      = 25;
$score    = -10;
$students = 150;

echo "<h3>الأرقام الصحيحة (Integer):</h3>";
echo "<p>العمر: $age</p>";
echo "<p>الدرجة: $score</p>";
echo "<p>الجمع: " . ($age + $students) . "</p>";
echo "<p>الباقي من القسمة: " . (17 % 5) . "</p>"; // modulo

// ===== Float — الأرقام العشرية =====
$price   = 99.99;
$tax     = 0.15; // 15%
$total   = $price + ($price * $tax);

echo "<h3>الأرقام العشرية (Float):</h3>";
echo "<p>السعر: $price ريال</p>";
echo "<p>الضريبة (15%): " . ($price * $tax) . " ريال</p>";
echo "<p>الإجمالي: " . round($total, 2) . " ريال</p>"; // تقريب لخانتين

// ===== Boolean — صح أو غلط =====
$is_logged_in = true;
$is_admin     = false;
$has_discount = true;

echo "<h3>القيم المنطقية (Boolean):</h3>";
echo "<p>مسجّل دخول؟ " . ($is_logged_in ? "نعم ✅" : "لا ❌") . "</p>";
echo "<p>أدمن؟ " . ($is_admin ? "نعم ✅" : "لا ❌") . "</p>";

// ===== Null — فراغ =====
$middle_name = null; // ما عنده قيمة

echo "<h3>القيمة الفارغة (Null):</h3>";
echo "<p>الاسم الأوسط: " . ($middle_name ?? "غير محدد") . "</p>"; // ?? = null coalescing

// ===== التحقق من نوع المتغير =====
echo "<h3>نوع كل متغير:</h3>";
echo "<p>نوع الاسم: " . gettype($full_name) . "</p>";
echo "<p>نوع العمر: " . gettype($age) . "</p>";
echo "<p>نوع السعر: " . gettype($price) . "</p>";
echo "<p>نوع المسجّل: " . gettype($is_logged_in) . "</p>";
echo "<p>نوع الفارغ: " . gettype($middle_name) . "</p>";
?>
