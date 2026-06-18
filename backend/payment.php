<?php
$conn = new mysqli("localhost", "root", "", "agri_supply_chain");

$order_id = $_GET['order_id'];

// fetch order
$result = $conn->query("SELECT * FROM orders WHERE id='$order_id'");
$row = $result->fetch_assoc();

// amount (you can change logic)
$amount = $row['quantity']; 
$upi_id = "yourupi@okaxis"; // 🔴 CHANGE THIS
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
</head>
<body>

<h2>UPI Payment</h2>

<p>Order ID: <?php echo $order_id; ?></p>
<p>Amount: ₹<?php echo $amount; ?></p>

<!-- PAY BUTTON -->
<a href="upi://pay?pa=<?php echo $upi_id; ?>&pn=AgriApp&am=<?php echo $amount; ?>&cu=INR">
    <button style="padding:10px; background:green; color:white;">
        Pay Now via UPI
    </button>
</a>

<br><br>

<h3>After Payment</h3>

<!-- CONFIRM PAYMENT -->
<form action="verify_payment.php" method="POST">

    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

    Enter Transaction ID:<br>
    <input type="text" name="txn_id" required><br><br>

    <button type="submit">Confirm Payment</button>

</form>

</body>
</html>