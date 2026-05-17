<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "news_system");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>