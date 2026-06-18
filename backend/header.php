<?php
session_start();
include("db.php");

/* 🔐 Check login */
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

<!-- 🌾 NAVBAR -->
<nav class="navbar navbar-expand-lg" style="background:#2f5d3f;">
<div class="container">

<a class="navbar-brand text-white fw-bold">
🌾 Agri Supply Chain
</a>

<div class="ms-auto">

<span class="text-white me-3 fw-semibold">
👤 Welcome, <?php echo htmlspecialchars($username); ?>
</span>

<a href="logout.php" class="nav-link d-inline text-white">
Logout
</a>

</div>

</div>
</nav>