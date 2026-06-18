<?php
include("../config.php");
session_start();

$buyer_id = $_SESSION['user_id'];
$crop_id = $_GET['id'];

if(isset($_POST['submit'])){

$qty = $_POST['qty'];

$query = "INSERT INTO requests
(buyer_id, crop_id, quantity, status)
VALUES
('$buyer_id','$crop_id','$qty','pending')";

mysqli_query($conn,$query);

echo "Request Sent Successfully";
}
?>

<h2>Send Purchase Request</h2>

<form method="POST">

Quantity Needed:<br>
<input type="number" name="qty" required><br><br>

<button name="submit">Send Request</button>

</form>