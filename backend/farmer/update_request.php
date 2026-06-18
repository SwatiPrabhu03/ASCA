<?php
include("../config.php");
session_start();

$id = $_GET['id'];
$status = $_GET['status'];

$query = "UPDATE requests 
          SET status='$status' 
          WHERE request_id='$id'";

mysqli_query($conn,$query);

header("Location: view_requests.php");
exit;
?>