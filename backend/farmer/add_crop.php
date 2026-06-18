<?php
include("../config.php");

if(isset($_POST['submit'])){

$crop=$_POST['crop'];
$qty=$_POST['qty'];
$price=$_POST['price'];
$location=$_POST['location'];

$query="INSERT INTO crops(crop_name,quantity,price,location)
VALUES('$crop','$qty','$price','$location')";

mysqli_query($conn,$query);

echo "Crop Added";

}
?>

<form method="POST">

<input type="text" name="crop" placeholder="Crop Name">

<input type="number" name="qty" placeholder="Quantity">

<input type="text" name="price" placeholder="Price">

<input type="text" name="location" placeholder="Location">

<button name="submit">Add Crop</button>

</form>