<?php
session_start();

if($_SESSION['role'] != "farmer"){
    header("Location: ../login.php");
}
?>

<h1>Farmer Dashboard</h1>

<a href="add_crop.php">Add Crop</a>
<a href="view_crops.php">View My Crops</a>
<a href="../logout.php">Logout</a>