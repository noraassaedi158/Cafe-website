<?php
// الاتصال بقاعدة البيانات (ملف مشترك لكل البنات)
$host = "localhost";
$user = "root";      // المستخدم الافتراضي في XAMPP
$pass = "";          // XAMPP بدون كلمة مرور افتراضياً
$dbname = "velora";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4"); // عشان العربي يطلع صح
?>