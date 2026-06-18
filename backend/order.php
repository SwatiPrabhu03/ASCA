<?php
session_start();
$conn = new mysqli("localhost", "root", "", "agri_supply_chain");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🔐 Secure inputs
$crop_id = mysqli_real_escape_string($conn, $_POST['crop_id']);
$buyer_name = mysqli_real_escape_string($conn, $_POST['buyer_name']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$quantity = mysqli_real_escape_string($conn, $_POST['quantity']);

// ✅ NEW: get logged-in user_id
$user_id = $_SESSION['user_id'];

// ✅ Validation
if(empty($buyer_name) || empty($phone) || empty($quantity)){
    die("All fields are required!");
}

if($quantity <= 0){
    die("Invalid quantity!");
}

// ✅ Check crop exists + get farmer_id
$check = $conn->query("SELECT * FROM crops WHERE id='$crop_id'");
if($check->num_rows == 0){
    die("Invalid crop selected!");
}

$crop = $check->fetch_assoc();
$farmer_id = $crop['farmer_id']; // for notification

// ✅ INSERT ORDER (UPDATED WITH user_id)
$sql = "INSERT INTO orders 
        (crop_id, buyer_name, phone, quantity, order_status, user_id)
        VALUES 
        ('$crop_id', '$buyer_name', '$phone', '$quantity', 'Pending', '$user_id')";

if ($conn->query($sql) === TRUE) {

    // 🔔 Notification
    $message = "📦 New order received for your crop!";

    $conn->query("INSERT INTO notifications (user_id, message)
                  VALUES ('$farmer_id', '$message')");

    echo "Order placed successfully!";

} else {
    echo "Something went wrong. Please try again.";
}

$conn->close();
echo $user_id;
exit();
?>