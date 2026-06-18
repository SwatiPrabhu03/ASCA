<?php
session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    die("Login required");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $message = $_POST["message"];
    $user_id = $_SESSION["user_id"];

    $sql = "INSERT INTO feedback (user_id, name, message)
            VALUES ('$user_id', '$name', '$message')";

    if ($conn->query($sql)) {
        echo "<script>alert('Feedback submitted successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>

<!-- ✅ Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ✅ Background (INLINE - NO ISSUE METHOD) -->
<style>
body{
    min-height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('images/Farm.jpeg') no-repeat center center fixed;
    background-size: cover;
}

/* card style */
.card{
    max-width:500px;
    margin:auto;
    padding:20px;
    border-radius:12px;
    background: rgba(255,255,255,0.9);
}
</style>

</head>

<body>

<!-- ✅ NAVBAR -->
<?php include("navbar.php"); ?>

<div class="container mt-5">

<div class="card shadow">

<h3 class="text-center mb-3">Give Feedback</h3>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>

<textarea name="message" class="form-control mb-3" placeholder="Your Feedback" required></textarea>

<button type="submit" class="btn btn-success w-100">Submit</button>

</form>

</div>

</div>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>