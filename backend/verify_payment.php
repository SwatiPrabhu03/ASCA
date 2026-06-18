<?php
$conn = new mysqli("localhost", "root", "", "agri_supply_chain");

$order_id = $_POST['order_id'];
$txn_id = $_POST['txn_id'];

// basic validation
if(empty($txn_id)){
    die("Transaction ID required!");
}

// update order
$sql = "UPDATE orders 
        SET payment_status='Paid', payment_id='$txn_id' 
        WHERE id='$order_id'";

if($conn->query($sql) === TRUE){
    echo "Payment Successful!";
} else {
    echo "Error updating payment!";
}
?>