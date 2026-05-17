<?php
include "config.php";

$message = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
        } else {
            $message = "كلمة المرور غير صحيحة";
        }
    } else {
        $message = "الإيميل غير موجود";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>تسجيل الدخول</h2>

        <?php if ($message != "") { ?>
            <p class="error"><?= $message; ?></p>
        <?php } ?>

        <form method="POST">
            <input type="email" name="email" placeholder="الإيميل" required>
            <input type="password" name="password" placeholder="كلمة المرور" required>

            <button type="submit" name="login">دخول</button>
        </form>

        <p class="center">
            لا تملك حساب؟
            <a href="register.php">إنشاء حساب</a>
        </p>
    </div>
</div>

</body>
</html>