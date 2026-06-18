<?php

$servername = "localhost";
$username   = "root";
$password   = "";   // XAMPP default
$database   = "agri_supply_chain";

$conn = new mysqli($servername, $username, $password, $database);

// ✅ Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Set charset (important for ₹, emojis, etc.)
$conn->set_charset("utf8mb4");

?>