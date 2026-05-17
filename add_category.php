<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];

    $sql = "INSERT INTO categories (name) VALUES ('$name')";

    if (mysqli_query($conn, $sql)) {
        header("Location: categories.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>إضافة فئة</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>إضافة فئة</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="اسم الفئة" required>
            <button type="submit" name="add" class="btn-success">إضافة</button>
        </form>

        <br>
        <a href="dashboard.php" class="btn">رجوع</a>
    </div>
</div>

</body>
</html>