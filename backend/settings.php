<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Settings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <?php include("navbar.php"); ?>

<div class="container mt-5">

<h3>⚙️ Settings</h3>

<div class="card p-4 mt-3">

<a href="change_password.php" class="btn btn-warning mb-2">Change Password</a>

<a href="logout.php" class="btn btn-danger">Logout</a>

</div>

</div>

</body>
</html>