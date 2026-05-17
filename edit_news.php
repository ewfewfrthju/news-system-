<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$id = $_GET['id'];

$news_result = mysqli_query($conn, "SELECT * FROM news WHERE id=$id");
$news = mysqli_fetch_assoc($news_result);

$categories = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];

    if ($_FILES['image']['name'] != "") {
        $image_name = time() . "_" . $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($image_tmp, "uploads/" . $image_name);

        $sql = "UPDATE news 
                SET title='$title',
                    category_id='$category_id',
                    details='$details',
                    image='$image_name'
                WHERE id=$id";
    } else {
        $sql = "UPDATE news 
                SET title='$title',
                    category_id='$category_id',
                    details='$details'
                WHERE id=$id";
    }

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
    <title>تعديل الخبر</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>تعديل الخبر</h2>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="title" value="<?= $news['title']; ?>" required>

            <select name="category_id" required>
                <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
                    <option value="<?= $cat['id']; ?>"
                        <?php if ($cat['id'] == $news['category_id']) echo "selected"; ?>>
                        <?= $cat['name']; ?>
                    </option>
                <?php } ?>
            </select>

            <textarea name="details" required><?= $news['details']; ?></textarea>

            <p>الصورة الحالية:</p>
            <img src="uploads/<?= $news['image']; ?>" width="120">

            <input type="file" name="image">

            <button type="submit" name="update" class="btn-warning">تحديث الخبر</button>
        </form>

        <br>
        <a href="news.php" class="btn">رجوع</a>
    </div>
</div>

</body>
</html>