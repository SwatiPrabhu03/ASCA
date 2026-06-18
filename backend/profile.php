<?php
session_start();
include("db.php");

$user_id = $_SESSION["user_id"];
$result = $conn->query("SELECT * FROM users WHERE user_id=$user_id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#fafafa;
}

/* Profile Container */
.profile-box{
    max-width:400px;
    margin:auto;
    margin-top:50px;
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

/* Profile Image */
.profile-img{
    width:110px;
    height:110px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #2E7D32;
    margin-bottom:10px;
}

/* Username */
.username{
    font-size:20px;
    font-weight:bold;
}

/* Buttons */
.btn-custom{
    width:100%;
    margin-top:10px;
}
</style>

</head>

<body>
<?php include("navbar.php"); ?>
<div class="profile-box">

<?php
if($user['profile_pic']){
    echo "<img src='uploads/".$user['profile_pic']."' class='profile-img'>";
}else{
    echo "<img src='https://i.pravatar.cc/150' class='profile-img'>";
}
?>

<div class="username"><?php echo $user['username']; ?></div>

<p><?php echo $user['email']; ?></p>
<p><?php echo $user['mobile_number']; ?></p>
<p><b><?php echo $user['user_role']; ?></b></p>

<a href="edit_profile.php" class="btn btn-success btn-custom">Edit Profile</a>
<a href="settings.php" class="btn btn-dark btn-custom">Settings</a>

</div>

</body>
</html>