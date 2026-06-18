<?php
$conn = new mysqli("localhost", "root", "", "agri_supply_chain");

$result = $conn->query("SELECT * FROM orders");

echo "<h2>Orders</h2>";

while($row = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>";

  echo "Order ID: " . $row['id'] . "<br>";
    echo "Buyer: " . $row['buyer_name'] . "<br>";
    echo "Phone: " . $row['phone'] . "<br>";
    echo "Quantity: " . $row['quantity'] . "<br>";
    echo "Status: " . $row['order_status'] . "<br>";

    echo "</div>";
}
?>