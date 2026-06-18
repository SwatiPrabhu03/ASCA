<?php
session_start();
$conn = new mysqli("localhost", "root", "", "agri_supply_chain");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// fetch notifications
$result = $conn->query("SELECT * FROM notifications 
                        WHERE user_id='$user_id' 
                        ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Notifications</title>
<link rel="stylesheet" href="style.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f7f4;
}

.card{
    margin-bottom:15px;
    border-radius:12px;
}

.unread{
    background:#e8f5e9;
    font-weight:bold;
}
</style>

</head>

<body>
<?php include("navbar.php"); ?>
<div class="container mt-4">

<h3 class="mb-4">🔔 Notifications</h3>

<?php
if($result->num_rows > 0){

    while($row = $result->fetch_assoc()){

        $class = ($row['status'] == 'unread') ? 'card unread p-3' : 'card p-3';

        echo "<div class='$class'>";
        echo "<p>".$row['message']."</p>";
        echo "<small>".$row['created_at']."</small>";
        echo "</div>";

        // mark as read
        $id = $row['id'];
        $conn->query("UPDATE notifications SET status='read' WHERE id='$id'");
    }

}else{
    echo "<p>No notifications</p>";
}
?>

<a href="farmer.php" class="btn btn-success mt-3">⬅ Back</a>

</div>

</body>
</html>