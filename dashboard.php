<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velora cafe - Dashboard</title>
    <link rel="stylesheet" href="main.css">
    <link rel="icon" type="image/png" href="cafe-images/Velora.png">
</head>
<body>

    <h1 style="text-align:center; color:#563B2C;">Dashboard</h1>

    <!-- كل بنت لها ملف داخل مجلد dashboard، ويظهر قسمها إذا كان ملفها موجود -->
    <?php
    $sections = [
        "dashboard/offers.php",      // رغد
        "dashboard/menu_items.php",  // نورة
        "dashboard/recipes.php",     // رزان
        "dashboard/reviews.php"      // مشاعل
    ];

    foreach ($sections as $file) {
        if (file_exists($file)) {
            include $file;
        }
    }
    ?>

</body>
</html>