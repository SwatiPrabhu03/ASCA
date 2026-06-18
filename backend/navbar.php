<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// check login
if (!isset($_SESSION["user_id"])) {
    return;
}

// default role (for safety)
$role = $_SESSION["role"] ?? "buyer";
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-success px-3">

    <a class="navbar-brand fw-bold" href="#">ASCA</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

        <ul class="navbar-nav ms-auto">

            <!-- Common -->
            <li class="nav-item">
                <a class="nav-link" href="view_crops.php">Crops</a>
            </li>

            <!-- 👨‍🌾 Farmer Menu -->
            <?php if($role == "farmer"){ ?>

                <li class="nav-item">
                    <a class="nav-link" href="farmer.php">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="add_crop.php">Add Crop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="farmer_orders.php">Orders</a>
                </li>

            <?php } ?>

            <!-- 🛒 Buyer Menu -->
            <?php if($role == "buyer"){ ?>

                <li class="nav-item">
                    <a class="nav-link" href="buyer_orders.php">My Orders</a>
                </li>

            <?php } ?>

            <!-- Common -->
            <li class="nav-item">
                <a class="nav-link" href="feedback.php">Feedback</a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-warning" href="logout.php">Logout</a>
            </li>

        </ul>

    </div>

</nav>