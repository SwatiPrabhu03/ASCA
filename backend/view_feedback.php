<?php
include("db.php");

$result = $conn->query("SELECT * FROM feedback ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>
</head>

<body>
    <?php include("navbar.php"); ?>

<h3>User Feedback</h3>

<?php while($row = $result->fetch_assoc()){ ?>

<div style="border:1px solid #ccc; padding:10px; margin:10px;">
    <b><?php echo $row['name']; ?></b><br>
    <?php echo $row['message']; ?><br>
    <small><?php echo $row['created_at']; ?></small>
</div>

<?php } ?>

</body>
</html>