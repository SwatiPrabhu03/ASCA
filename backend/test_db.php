<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","root","","agri_supply_chain");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully ✅";

?>