<?php
include("../config.php");
session_start();

/* 🔒 Check login */
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];

/* 📊 Get requests made by this buyer */
$query = "SELECT requests.*, crops.crop_name 
          FROM requests
          JOIN crops ON requests.crop_id = crops.crop_id
          WHERE requests.buyer_id = '$buyer_id'";

$result = mysqli_query($conn,$query);
?>

<h2>My Purchase Requests</h2>

<table border="1" cellpadding="10">

<tr>
<th>Crop</th>
<th>Quantity</th>
<th>Status</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['crop_name']; ?></td>
<td><?php echo $row['quantity']; ?> KG</td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

<br>
<a href="dashboard.php">Back</a>