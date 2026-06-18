<?php
session_start();
include("db.php");

/* 🔐 Allow only admin */
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit();
}

/* 📊 Fetch data */
$users = $conn->query("SELECT name, email, role FROM users");
$crops = $conn->query("SELECT crop_name, location FROM crops");
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Admin Panel</title>
<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{ font-family:'Segoe UI', Arial; background:#f4f7f4; }
.container{ margin-top:40px; }
h2{ margin-bottom:25px; }
.table{ background:white; }
</style>
</head>

<body>
    <?php include("navbar.php"); ?>

<div class="container">

<h2>👑 Admin Panel</h2>

<h4>Users</h4>
<table class="table table-bordered table-striped">
<tr><th>Name</th><th>Email</th><th>Role</th></tr>

<?php while($u = $users->fetch_assoc()) { ?>
<tr>
<td><?php echo $u['name']; ?></td>
<td><?php echo $u['email']; ?></td>
<td><?php echo $u['role']; ?></td>
</tr>
<?php } ?>

</table>

<h4>Crops</h4>
<table class="table table-bordered table-striped">
<tr><th>Crop</th><th>Location</th></tr>

<?php while($c = $crops->fetch_assoc()) { ?>
<tr>
<td><?php echo $c['crop_name']; ?></td>
<td><?php echo $c['location']; ?></td>
</tr>
<?php } ?>

</table>

<a href="logout.php" class="btn btn-danger">🚪 Logout</a>

</div>

</body>
</html>