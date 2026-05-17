<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$categories = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id'];

    $image_name = time() . "_" . $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($image_tmp, "uploads/" . $image_name);

    $sql = "INSERT INTO news 
            (title, category_id, details, image, user_id, status)
            VALUES 
            ('$title', '$category_id', '$details', '$image_name', '$user_id', 'active')";

    if (mysqli_query($conn, $sql)) {
        header("Location: news.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>إضافة خبر</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>إضافة خبر</h2>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="عنوان الخبر" required>

            <select name="category_id" required>
                <option value="">اختر الفئة</option>

                <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
                    <option value="<?= $cat['id']; ?>">
                        <?= $cat['name']; ?>
                    </option>
                <?php } ?>
            </select>

            <textarea name="details" placeholder="تفاصيل الخبر" required></textarea>

            <input type="file" name="image" required>

            <button type="submit" name="add" class="btn-success">حفظ الخبر</button>
        </form>

        <br>
        <a href="dashboard.php" class="btn">رجوع</a>
    </div>
</div>

</body>
</html>