<?php
session_start();
include("db.php");

// 🔐 check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// fetch only this buyer's orders
$result = $conn->query("
    SELECT orders.*, crops.crop_name 
    FROM orders
    JOIN crops ON orders.crop_id = crops.id
    ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* 🌄 Background Image */
body{
    background-image: url('images/Farm.jpeg'); /* change path if needed */
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    min-height: 100vh;
    margin: 0;
}

/* 🌑 Dark overlay for better visibility */
body::before{
    content: "";
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: -1;
}

/* 📦 Main container */
.container{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 15px;
}

/* 🧾 Cards */
.card{
    margin-bottom: 20px;
    padding: 20px;
    border-radius: 15px;
    background: rgba(255,255,255,0.85);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: 0.3s;
}

/* ✨ Hover effect */
.card:hover{
    transform: scale(1.02);
}

/* 🎨 Status colors */
.status-pending{
    color: orange;
    font-weight: bold;
}
.status-accepted{
    color: green;
    font-weight: bold;
}
.status-rejected{
    color: red;
    font-weight: bold;
}

/* 🧾 Heading */
h3{
    color: white;
    font-weight: bold;
}

</style>

</head>

<body>
    <?php include("navbar.php"); ?>

<div class="container mt-5">

<h3 class="mb-4">🛒 My Orders</h3>

<?php
if($result->num_rows > 0){

    while($row = $result->fetch_assoc()){
?>

<div class="card">

    <h5>🌾 <?php echo $row['crop_name']; ?></h5>

    <p><b>Quantity:</b> <?php echo $row['quantity']; ?></p>

    <p><b>Status:</b> 
        <?php
        if($row['order_status'] == "Pending"){
            echo "<span class='status-pending'>Pending</span>";
        } elseif($row['order_status'] == "Accepted"){
            echo "<span class='status-accepted'>Accepted</span>";
        } else {
            echo "<span class='status-rejected'>Rejected</span>";
        }
        ?>
    </p>

</div>

<?php
    }

}else{
    echo "<p style='color:white;'>No orders found</p>";
}
?>

</div>

</body>
</html>