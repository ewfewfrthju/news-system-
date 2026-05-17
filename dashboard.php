<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>لوحة التحكم</h2>

        <p class="center">
            مرحبًا: <?= $_SESSION['user_name']; ?>
        </p>

        <ul class="menu">
            <li><a href="add_category.php">إضافة فئة</a></li>
            <li><a href="categories.php">عرض الفئات</a></li>
            <li><a href="add_news.php">إضافة خبر</a></li>
            <li><a href="news.php">عرض جميع الأخبار</a></li>
            <li><a href="deleted_news.php">عرض الأخبار المحذوفة</a></li>
            <li><a href="logout.php">تسجيل الخروج</a></li>
        </ul>
    </div>
</div>

</body>
</html>