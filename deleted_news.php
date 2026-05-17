<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$sql = "
SELECT news.*, categories.name AS category_name, users.name AS user_name
FROM news
JOIN categories ON news.category_id = categories.id
JOIN users ON news.user_id = users.id
WHERE news.status = 'deleted'
ORDER BY news.id DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>الأخبار المحذوفة</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>الأخبار المحذوفة</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>عنوان الخبر</th>
                <th>الفئة</th>
                <th>التفاصيل</th>
                <th>الصورة</th>
                <th>المستخدم</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['title']; ?></td>
                    <td><?= $row['category_name']; ?></td>
                    <td><?= $row['details']; ?></td>
                    <td>
                        <img src="uploads/<?= $row['image']; ?>" width="100">
                    </td>
                    <td><?= $row['user_name']; ?></td>
                </tr>
            <?php } ?>
        </table>

        <br>
        <a href="dashboard.php" class="btn">رجوع</a>
    </div>
</div>

</body>
</html>