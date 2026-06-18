<?php
session_start();

/* 🔒 Only admin allowed */
if($_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit;
}
?>

<h1>Admin Panel ⚙️</h1>

<a href="view_users.php">View Users</a><br><br>

<a href="view_crops.php">View All Crops</a><br><br>

<a href="view_requests.php">View All Requests</a><br><br>

<a href="../logout.php">Logout</a>