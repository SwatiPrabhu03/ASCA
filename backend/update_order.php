<?php
include("db.php");

$id = $_GET['id'];
$status = $_GET['status'];

$conn->query("UPDATE orders SET order_status='$status' WHERE id='$id'");

header("Location: farmer_orders.php");
exit();
?>