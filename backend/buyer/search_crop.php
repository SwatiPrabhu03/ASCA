<?php
include("../config.php");

$query="SELECT * FROM crops";
$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result)){

echo $row['crop_name'];
echo $row['price'];

}
?>