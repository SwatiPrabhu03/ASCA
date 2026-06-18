<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    die("Login required");
}

$user_id = $_SESSION["user_id"];

$result = $conn->query("
    SELECT orders.*, crops.crop_name 
    FROM orders
    JOIN crops ON orders.crop_id = crops.id
    WHERE crops.farmer_id = '$user_id'
    ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Farmer Orders</title>
<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('images/Farm.jpeg') no-repeat center center fixed;
    background-size: cover;
}

.container{
    background: rgba(255,255,255,0.9);
    padding:20px;
    border-radius:15px;
}

.card{
    margin-bottom:15px;
    padding:15px;
    border-radius:12px;
}
</style>

</head>

<body>
    <?php include("navbar.php"); ?>

<div class="container mt-4">

<h3 class="mb-4 text-center">📦 Farmer Orders</h3>

<?php
if($result->num_rows > 0){

    while($row = $result->fetch_assoc()){
?>

<div class="card">

<h5>🌾 <?php echo $row['crop_name']; ?></h5>

<p><b>Buyer:</b> <?php echo $row['buyer_name']; ?></p>
<p><b>Phone:</b> <?php echo $row['phone']; ?></p>
<p><b>Quantity:</b> <?php echo $row['quantity']; ?></p>

<p><b>Status:</b> 
<?php
if($row['order_status'] == "Pending"){
    echo "<span style='color:orange;'>Pending</span>";
} elseif($row['order_status'] == "Accepted"){
    echo "<span style='color:green;'>Accepted</span>";
} else {
    echo "<span style='color:red;'>Rejected</span>";
}
?>
</p>

<?php if($row['order_status'] == "Pending"){ ?>

<a href="update_order.php?id=<?php echo $row['id']; ?>&status=Accepted"
   class="btn btn-success btn-sm">Accept</a>

<a href="update_order.php?id=<?php echo $row['id']; ?>&status=Rejected"
   class="btn btn-danger btn-sm">Reject</a>

<?php } ?>

</div>

<?php
    }

}else{
    echo "<p class='text-center'>No orders found</p>";
}
?>

</div>

</body>
</html>