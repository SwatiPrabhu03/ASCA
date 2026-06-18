<?php
$conn = new mysqli("localhost", "root", "", "agri_supply_chain");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$crop_name = mysqli_real_escape_string($conn, $_POST['crop_name']);
$price = mysqli_real_escape_string($conn, $_POST['price']);
$quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
$farmer_name = mysqli_real_escape_string($conn, $_POST['farmer_name']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$market_price = mysqli_real_escape_string($conn, $_POST['market_price']);

if(empty($crop_name) || empty($price) || empty($quantity)){
    die("All fields are required!");
}

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

if(!in_array($_FILES['image']['type'], $allowed_types)){
    die("Only JPG and PNG images allowed!");
}

move_uploaded_file($tmp, "uploads/" . $image);

$sql = "INSERT INTO crops (crop_name, price, quantity, farmer_name, phone, image, market_price)
VALUES ('$crop_name', '$price', '$quantity', '$farmer_name', '$phone', '$image', '$market_price')";

if ($conn->query($sql) === TRUE) {
    echo "Crop added successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>