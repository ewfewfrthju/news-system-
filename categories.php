<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$result = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>عرض الفئات</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>عرض الفئات</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>اسم الفئة</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['name']; ?></td>
                </tr>
            <?php } ?>
        </table>

        <br>
        <a href="dashboard.php" class="btn">رجوع</a>
    </div>
</div>

</body>
</html>