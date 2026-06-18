<!DOCTYPE html>
<html>
<head>
<title>Agri Supply Chain</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<!-- Animation -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>

/* ===== GENERAL ===== */
body{
    font-family:'Segoe UI', Arial, sans-serif;
    background:#f6f7f6;
}

/* ===== NAVBAR ===== */
.navbar{
    background:#2f5d3f;
}
.navbar-brand, .nav-link{
    color:white !important;
    font-weight:600;
}

/* ===== HERO ===== */
.hero{
    background:
        linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url("images/farm.jpeg") center/cover no-repeat;

    height:560px;
    color:white;
    display:flex;
    align-items:center;
}

.hero h1{
    font-size:56px;
    font-weight:700;
}

.btn-main{
    background:#3fa34d;
    color:white;
    font-weight:bold;
    border-radius:8px;
    padding:12px 26px;
}

/* ===== SECTION ===== */
.section{
    padding:80px 0;
}

/* ===== FEATURE CARDS ===== */
.card-feature{
    border:none;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
    padding:30px;
    text-align:center;
    background:white;
    transition:0.3s;
}
.card-feature:hover{
    transform:translateY(-8px);
}

/* ===== PRODUCT CARDS ===== */
.card-product{
    border:none;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.12);
    transition:0.3s;
}
.card-product:hover{
    transform:translateY(-6px);
}
.card-product img{
    height:200px;
    object-fit:cover;
}

/* ===== STATS ===== */
.stats{
    background:#2f5d3f;
    color:white;
    text-align:center;
}
.stats h2{ font-weight:700; }

/* ===== FOOTER ===== */
.footer{
    background:#1f3f2b;
    color:white;
    padding:25px;
    text-align:center;
}

</style>
</head>

<body>

<!-- 🌾 NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
<a class="navbar-brand">🌾 Agri Supply Chain</a>

<div class="ms-auto">
<a href="login.php" class="nav-link d-inline">Login |</a>
<a href="register.php" class="nav-link d-inline">Register</a><br><br>
<a href="profile.php">👤 Profile</a>
<a href="settings.php">⚙️ Settings</a>
</div>
</div>
</nav>

<!-- 🌾 HERO -->
<div class="hero">
  <div class="container" data-aos="fade-up">

    <h1>Smart Agriculture Marketplace 🌱</h1>
    <p class="lead">Connecting Farmers & Buyers Directly</p>

    <a href="register.php" class="btn btn-main mt-3">
      Get Started
    </a>

  </div>
</div>

<!-- 🌾 FEATURES -->
<div class="section container text-center">

<h2 class="mb-5">What We Offer</h2>

<div class="row">

<div class="col-md-4 mb-4" data-aos="fade-up">
<div class="card card-feature">
<img src="images/farmer.jpeg" class="img-fluid rounded mb-3">
<h5>👨‍🌾 Direct Farmer Access</h5>
<p>Buy directly from farmers without middlemen.</p>
</div>
</div>

<div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="150">
<div class="card card-feature">
<img src="images/organic.jpeg" class="img-fluid rounded mb-3">
<h5>🌿 Fresh Organic Produce</h5>
<p>Quality crops harvested from farms.</p>
</div>
</div>

<div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
<div class="card card-feature">
<img src="images/delivery.jpeg" class="img-fluid rounded mb-3">
<h5>📦 Easy Ordering</h5>
<p>Simple request and delivery process.</p>
</div>
</div>

</div>
</div>

<!-- 🌾 PRODUCTS -->
<div class="section container">

<h2 class="text-center mb-5">Latest Crops</h2>

<div class="row">

<div class="col-md-3" data-aos="zoom-in">
<div class="card card-product">
<img src="images/farm2.jpeg">
<div class="p-3">
<h6>Rice 🌾</h6>
<p>Fresh harvest</p>
</div>
</div>
</div>

<div class="col-md-3" data-aos="zoom-in" data-aos-delay="150">
<div class="card card-product">
<img src="images/farm3.jpeg">
<div class="p-3">
<h6>Wheat 🌾</h6>
<p>Premium quality</p>
</div>
</div>
</div>

<div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
<div class="card card-product">
<img src="images/farm4.jpeg">
<div class="p-3">
<h6>Sugarcane 🎋</h6>
<p>Organic produce</p>
</div>
</div>
</div>

<div class="col-md-3" data-aos="zoom-in" data-aos-delay="450">
<div class="card card-product">
<img src="images/farm5.jpeg">
<div class="p-3">
<h6>Corn 🌽</h6>
<p>Farm fresh</p>
</div>
</div>
</div>

</div>
</div>

<!-- 🌾 STATS -->
<div class="section stats">

<div class="container">
<div class="row">

<div class="col-md-4" data-aos="fade-up">
<h2>500+</h2>
<p>Farmers</p>
</div>

<div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
<h2>1200+</h2>
<p>Buyers</p>
</div>

<div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
<h2>3000+</h2>
<p>Orders Completed</p>
</div>

</div>
</div>
</div>

<!-- 🌾 FOOTER -->
<div class="footer">
© 2026 Agri Supply Chain System
</div>

<!-- Animation Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();
</script>

</body>
</html>