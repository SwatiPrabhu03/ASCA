<?php
include("../config.php");
session_start();

/* 🔒 Check if farmer logged in */
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$farmer_id = $_SESSION['user_id'];

/* 📊 Get requests for this farmer's crops */
$query = "SELECT requests.*, crops.crop_name 
          FROM requests
          JOIN crops ON requests.crop_id = crops.crop_id
          WHERE crops.farmer_id = '$farmer_id'";

$result = mysqli_query($conn,$query);
?>

<h2>Buyer Requests</h2>

<table border="1" cellpadding="10">

<tr>
<th>Crop</th>
<th>Quantity Requested</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['crop_name']; ?></td>
<td><?php echo $row['quantity']; ?> KG</td>
<td><?php echo $row['status']; ?></td>

<td>
<a href="update_request.php?id=<?php echo $row['request_id']; ?>&status=accepted">
Accept
</a>
|
<a href="update_request.php?id=<?php echo $row['request_id']; ?>&status=rejected">
Reject
</a>
</td>

</tr>

<?php } ?>

</table>

<br>
<a href="dashboard.php">Back</a>