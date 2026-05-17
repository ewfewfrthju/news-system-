<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$id = $_GET['id'];

$sql = "UPDATE news SET status='deleted' WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: news.php");
?>