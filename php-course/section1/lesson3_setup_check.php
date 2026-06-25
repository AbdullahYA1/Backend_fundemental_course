<?php
// ============================================================
// القسم 1 — الدرس 3: تجهيز بيئة العمل
// الفيديو: تثبيت XAMPP وVS Code وأول اختبار
// ============================================================

// هذا الملف للتأكد إن بيئتك شغّالة 100%

echo "<h1>✅ اختبار البيئة</h1>";

echo "<h2>1. إصدار PHP:</h2>";
echo "<p>" . phpversion() . "</p>";
// المطلوب: إصدار 8.0 أو أحدث

echo "<h2>2. الإضافات المفعّلة:</h2>";
$required_extensions = ['pdo', 'pdo_mysql', 'mysqli', 'json', 'session'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p>✅ $ext — مفعّل</p>";
    } else {
        echo "<p>❌ $ext — غير مفعّل (راجع php.ini)</p>";
    }
}

echo "<h2>3. مجلد الكتابة:</h2>";
$test_dir = __DIR__;
if (is_writable($test_dir)) {
    echo "<p>✅ المجلد قابل للكتابة</p>";
} else {
    echo "<p>❌ المجلد غير قابل للكتابة</p>";
}

echo "<h2>4. التاريخ والوقت:</h2>";
date_default_timezone_set('Asia/Riyadh'); // توقيت السعودية
echo "<p>" . date('Y-m-d H:i:s') . " (توقيت الرياض)</p>";

echo "<hr>";
echo "<h2>5. مسارات مفيدة:</h2>";
echo "<p><b>مجلد هذا الملف:</b> " . __DIR__ . "</p>";
echo "<p><b>اسم هذا الملف:</b> " . __FILE__ . "</p>";

echo "<hr>";
echo "<p style='color:green;font-size:20px;'>🎉 بيئتك جاهزة! ابدأ الكورس.</p>";

// معلومات إضافية للمطورين
echo "<hr><details><summary>معلومات تقنية إضافية</summary>";
phpinfo();
echo "</details>";
?>
