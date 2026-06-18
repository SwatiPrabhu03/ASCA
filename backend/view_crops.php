<?php
session_start();
include("db.php");

// fetch crops
$result = $conn->query("SELECT * FROM crops ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Available Crops</title>
<link rel="stylesheet" href="theme.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('images/Farm.jpeg') no-repeat center center fixed;
    background-size: cover;

}

.card{
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.crop-img{
    width:100%;
    height:180px;
    object-fit:cover;
    background:#ddd;
}
</style>

</head>

<body>
<?php include("navbar.php"); ?>
<div class="container mt-4">

<h2 class="text-center mb-4">🌾 Available Crops</h2>

<div class="row">

<?php
if($result->num_rows > 0){

    while($row = $result->fetch_assoc()){
?>

<div class="col-md-4 mb-4">

<div class="card">

<!-- 🖼️ IMAGE DISPLAY -->
<?php if(!empty($row['image'])){ ?>
    <img src="images/<?php echo $row['image']; ?>" class="crop-img">
<?php } else { ?>
    <div class="crop-img d-flex align-items-center justify-content-center">
        Crop Image 🌾
    </div>
<?php } ?>

<div class="p-3">

<h5><?php echo $row['crop_name']; ?></h5>

<p class="text-success fw-bold">₹ <?php echo $row['price']; ?>/<?php echo isset($row['unit']) ? strtoupper($row['unit']) : 'kg'; ?></p>

<p><b>Quantity:</b> <?php echo $row['quantity']; ?> <?php echo isset($row['unit']) ? strtoupper($row['unit']) : 'kg'; ?></p>
<p><b>Location:</b> <?php echo $row['location']; ?></p>
<p><b>Season:</b> <?php echo $row['season']; ?></p>

<!-- 🧾 ORDER FORM -->
<form action="order.php" method="POST">

<input type="hidden" name="crop_id" value="<?php echo $row['id']; ?>">

<input type="text" name="buyer_name" class="form-control mb-2" placeholder="Your Name" required>

<input type="text" name="phone" class="form-control mb-2" placeholder="Phone" required>

<input type="number" name="quantity" class="form-control mb-2" placeholder="Quantity" required>

<button type="submit" class="btn btn-dark w-100">Request 📦</button>

</form>

</div>

</div>

</div>

<?php
    }

}else{
    echo "<p>No crops available</p>";
}
?>

</div>

</div>

</body>
</html>