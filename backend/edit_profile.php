<?php
session_start();
include("db.php");

$user_id = $_SESSION["user_id"];

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $mobile = $_POST['mobile'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($image){
        $new_name = time()."_".$image;
        move_uploaded_file($tmp, "uploads/".$new_name);

        $conn->query("UPDATE users 
        SET username='$name', mobile_number='$mobile', profile_pic='$new_name', updated_at=NOW() 
        WHERE user_id=$user_id");
    } else {
        $conn->query("UPDATE users 
        SET username='$name', mobile_number='$mobile', updated_at=NOW() 
        WHERE user_id=$user_id");
    }

    header("Location: profile.php");
}

$result = $conn->query("SELECT * FROM users WHERE user_id=$user_id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <?php include("navbar.php"); ?>

<div class="container mt-5">

<h3>Edit Profile</h3>

<form method="POST" enctype="multipart/form-data" class="card p-4">

<input type="text" name="name" value="<?php echo $user['username']; ?>" class="form-control mb-2" required>

<input type="text" name="mobile" value="<?php echo $user['mobile_number']; ?>" class="form-control mb-2" required>

<input type="file" name="image" class="form-control mb-2">

<button name="update" class="btn btn-success">Update</button>

</form>

</div>

</body>
</html>