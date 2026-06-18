<?php
session_start();

/* 🔐 Allow ONLY admin users */
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<?php include("navbar.php"); ?>
<h1>👑 Admin Panel 🛠</h1>

<p>Welcome, Admin!</p>

<a href="logout.php">🚪 Logout</a>

</body>
</html>