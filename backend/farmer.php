<?php
session_start();
include("db.php");

$user_id = $_SESSION['user_id'];

// get unread notification count
$unread_result = $conn->query("SELECT COUNT(*) as total FROM notifications 
                              WHERE user_id='$user_id' AND status='unread'");

$unread = $unread_result->fetch_assoc()['total'];

/* 🔐 Check login FIRST */
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

/* 👤 Get username */
$user_id = $_SESSION["user_id"];
$user = $conn->query("SELECT name FROM users WHERE id='$user_id'")
             ->fetch_assoc();
$username = $user["name"];
?>

<?php
// 🔔 POPUP NOTIFICATION (with auto read)

$popup_result = $conn->query("SELECT * FROM notifications 
                             WHERE user_id='$user_id' AND status='unread' 
                             ORDER BY id DESC LIMIT 1");

if($popup = $popup_result->fetch_assoc()){

    $id = $popup['id'];

    // mark as read
    $conn->query("UPDATE notifications SET status='read' WHERE id='$id'");

    echo "<script>
        alert('🔔 ".$popup['message']."');
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta http-equiv="refresh" content="10">
    <link rel="stylesheet" href="style.css">
<title>Farmer Dashboard</title>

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

<a href="farmer.php" class="nav-link d-inline">Dashboard</a>

<a href="notifications.php" class="nav-link d-inline">
🔔 Notifications 
<?php if($unread > 0){ ?>
<span style="background:red;color:white;border-radius:50%;padding:3px 8px;font-size:12px;">
<?php echo $unread; ?>
</span>
<?php } ?>
</a>

<a href="logout.php" class="nav-link d-inline">Logout</a>

</div>
</div>
</nav>

<!-- 🌾 PAGE -->
<div class="page-bg">
<div class="container">

<div class="dashboard-card">

<!-- 🌾 IMAGE -->
<img src="images/farmer_banner.jpeg"
     class="img-fluid rounded mb-4"
     style="max-height:180px; object-fit:cover; width:100%;">

<h3 class="mb-4">👨‍🌾 Farmer Dashboard</h3>

<a href="add_crop.php" class="btn btn-main w-100">
🌾 Add Crop
</a>

<a href="farmer_orders.php" class="btn btn-main w-100">
📦 View Requests
</a>

<a href="logout.php" class="btn btn-danger w-100">
🚪 Logout
</a>

</div>

</div>
</div>

</body>
</html>