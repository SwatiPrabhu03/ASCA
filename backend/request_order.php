<?php
session_start();
include("db.php");

/* 🔐 Check login */
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

/* 🔐 Check crop ID */
if (!isset($_GET["crop_id"])) {
    header("Location: view_crops.php");
    exit();
}

$buyer_id = $_SESSION["user_id"];
$crop_id  = (int)$_GET["crop_id"];   // safer

/* 📦 Prevent duplicate pending orders (optional but good) */
$check = $conn->query("SELECT id FROM orders
                       WHERE crop_id='$crop_id'
                       AND buyer_id='$buyer_id'
                       AND status='Pending'");

if ($check->num_rows == 0) {

    /* ➕ Insert order */
    $conn->query("INSERT INTO orders (crop_id, buyer_id, status)
                  VALUES ('$crop_id', '$buyer_id', 'Pending')");
}

/* 🔁 Redirect to orders page */
header("Location: buyer_orders.php");
exit();
?>