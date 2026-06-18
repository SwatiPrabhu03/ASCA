<?php
session_start();
include("db.php");

/* 🔐 Check login + admin role FIRST */
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}

/* 👤 Get username */
$user_id = $_SESSION["user_id"];
$user = $conn->query("SELECT name FROM users WHERE id='$user_id'")
             ->fetch_assoc();
$username = $user["name"];
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* ===== GENERAL ===== */
body{
    font-family:'Segoe UI', Arial, sans-serif;
    margin:0;
}

/* ===== NAVBAR ===== */
.navbar{ background:#2f5d3f; }
.navbar-brand, .nav-link{ color:white !important; font-weight:600; }

/* ===== PAGE BACKGROUND ===== */
.page-bg{
    background:
        linear-gradient(rgba(240,247,240,0.96), rgba(240,247,240,0.96)),
        url("images/farm2.jpg") center/cover no-repeat;
    min-height:100vh;
    padding:70px 0;
}

/* ===== DASHBOARD CARD ===== */
.dashboard-card{
    background:white;
    border-radius:16px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    text-align:center;
}

/* ===== BUTTONS ===== */
.btn-main{
    background:#3fa34d;
    color:white;
    font-weight:bold;
    border-radius:10px;
    padding:12px;
    margin-bottom:15px;
}

.btn-main:hover{ background:#2f7c39; }

</style>
</head>

<body>
    <?php include("navbar.php"); ?>

<!-- 🌾 NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand">🌾 Agri Supply Chain</a>

<div class="ms-auto">

<span class="text-white me-3 fw-semibold">
👤 Welcome, <?php echo $username; ?>
</span>

<a href="admin_dashboard.php" class="nav-link d-inline">Dashboard</a>
<a href="logout.php" class="nav-link d-inline">Logout</a>

</div>
</div>
</nav>

<!-- 🌾 PAGE -->
<div class="page-bg">
<div class="container">

<div class="dashboard-card">

<!-- 👑 TOP IMAGE -->
<img src="images/admin_banner.jpeg"
     class="img-fluid rounded mb-4"
     style="max-height:180px; object-fit:cover; width:100%;">

<h3 class="mb-4">👑 Admin Dashboard</h3>

<a href="admin_panel.php" class="btn btn-main w-100">
📊 System Overview
</a>

<a href="view_crops.php" class="btn btn-main w-100">
🌾 View All Crops
</a>

<a href="logout.php" class="btn btn-danger w-100">
🚪 Logout
</a>

</div>

</div>
</div>

</body>
</html>