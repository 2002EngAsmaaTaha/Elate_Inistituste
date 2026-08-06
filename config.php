<?php
// تحديد متغيرات الاتصال بالسيرفر المحلي
$servername = "localhost";
$username = "root";      // اسم المستخدم الافتراضي في السيرفر المحلي
$password = "";          // كلمة المرور الافتراضية تكون فارغة
$dbname = "institute_db"; // ⚠️ استبدل هذا الاسم باسم قاعدة البيانات الخاصة بك في الـ phpMyAdmin

// إنشاء الاتصال
$conn = mysqli_connect($servername, $username, $password, $dbname);

// التحقق من نجاح الاتصال
if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// ضبط ترميز اللغة العربية لكي لا تظهر البيانات بشكل علامات استفهام أو رموز غريبة
mysqli_set_charset($conn, "utf8mb4");
?>