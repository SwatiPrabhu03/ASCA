<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    die("Login required");
}

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $crop_name   = $_POST["crop_name"];
    $quantity    = $_POST["quantity"];
    $price       = $_POST["price"];
    $farmer_name = $_POST["farmer_name"];
    $phone       = $_POST["phone"];
    $location    = $_POST["location"];
    $season      = $_POST["season"];
    $description = $_POST["description"];
    $market_price= $_POST["market_price"];
    $unit        = in_array($_POST['unit'] ?? '', ['kg','quintal']) ? $_POST['unit'] : 'kg';

    $farmer_id = $_SESSION["user_id"];

    // 🖼️ IMAGE UPLOAD
    $image = $_FILES["image"]["name"];
    $tmp   = $_FILES["image"]["tmp_name"];

    if (!empty($image)) {
        move_uploaded_file($tmp, "images/" . $image);
    }

    $sql = "INSERT INTO crops 
    (crop_name, quantity, unit, price, farmer_name, phone, location, season, description, market_price, image, farmer_id)
    VALUES 
    ('$crop_name','$quantity','$unit','$price','$farmer_name','$phone','$location','$season','$description','$market_price','$image','$farmer_id')";

    if ($conn->query($sql)) {
        $success = "Crop added successfully 🌾";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Crop</title>
<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('images/Farm.jpeg') no-repeat center center fixed;
    background-size: cover;
}

.card{
    max-width:500px;
    margin:auto;
    padding:20px;
    border-radius:12px;
    background: rgba(255,255,255,0.9);
}
</style>

</head>

<body>
<?php include("navbar.php"); ?>
<div class="container mt-5">

<div class="card shadow">

<h3 class="mb-3 text-center">🌾 Add Crop</h3>

<?php if(!empty($success)){ ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="crop_name" class="form-control mb-2" placeholder="Crop Name" required>

<input type="text" name="price" class="form-control mb-2" placeholder="Price" required>

<input type="text" name="quantity" class="form-control mb-2" placeholder="Quantity" required>

<input type="text" name="farmer_name" class="form-control mb-2" placeholder="Farmer Name" required>

<input type="text" name="phone" class="form-control mb-2" placeholder="Phone" required>

<input type="text" name="market_price" class="form-control mb-2" placeholder="Market Price">

<input type="text" name="location" class="form-control mb-2" placeholder="Location">

<input type="text" name="season" class="form-control mb-2" placeholder="Season">

<textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>

<label>Upload Image:</label>
<input type="file" name="image" class="form-control mb-3">

<button type="submit" class="btn btn-success w-100">Add Crop</button>

</form>

</div>
</div>

</body>
</html>