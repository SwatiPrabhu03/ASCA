<?php
session_start();
include("db.php");

$user_id = $_SESSION["user_id"];

if(isset($_POST['change'])){

    $old = $_POST['old'];
    $new = $_POST['new'];

    $res = $conn->query("SELECT password FROM users WHERE user_id=$user_id");
    $user = $res->fetch_assoc();

    if(!password_verify($old, $user['password'])){
        echo "<script>alert('Wrong old password');</script>";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$hash' WHERE user_id=$user_id");

        echo "<script>alert('Password updated'); window.location='settings.php';</script>";
    }
}
?>

<form method="POST" class="container mt-5">
<input type="password" name="old" placeholder="Old Password" class="form-control mb-2" required>
<input type="password" name="new" placeholder="New Password" class="form-control mb-2" required>
<button name="change" class="btn btn-primary">Update</button>
</form>