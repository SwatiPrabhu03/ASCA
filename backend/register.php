<?php
include("db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];
    $role     = $_POST["role"];

    /* 🔐 Hash password (VERY IMPORTANT) */
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    /* 🔎 Check if email already exists */
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");

    if ($check->num_rows > 0) {
        $error = "Email already registered ❌";
    } else {

        $sql = "INSERT INTO users (name, email, password, role)
                VALUES ('$name', '$email', '$hashed_password', '$role')";

        if ($conn->query($sql) === TRUE) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed ❌";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Agri Supply Chain - Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

/* ===== OFFICIAL UI DESIGN ===== */
:root {
    --primary: #2f7d4e;
    --secondary: #3fa34d;
    --accent: #1e5937;
    --bg-light: #f4f7ec;
    --text-dark: #1f2f25;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
    background: var(--bg-light);
    color: var(--text-dark);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ===== REGISTER CONTAINER ===== */
.register-wrapper {
    width: 100%;
    max-width: 900px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
}

.register-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 600px;
}

/* ===== LEFT SIDE ===== */
.register-image-side {
    background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px;
    color: white;
    text-align: center;
}

.register-image-side h2 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.3;
}

.register-image-side p {
    font-size: 16px;
    opacity: 0.9;
    margin: 0;
}

/* ===== RIGHT SIDE ===== */
.register-form-side {
    padding: 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    max-height: 600px;
    overflow-y: auto;
}

.register-form-header {
    margin-bottom: 30px;
}

.register-form-header h3 {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 10px;
}

.register-form-header p {
    color: #999;
    font-size: 14px;
}

/* ===== FORM ELEMENTS ===== */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 7px;
    font-size: 13px;
}

.form-control-custom {
    width: 100%;
    padding: 10px 13px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-control-custom:focus {
    outline: none;
    border-color: var(--secondary);
    box-shadow: 0 0 0 3px rgba(63, 163, 77, 0.1);
}

/* ===== BUTTON ===== */
.btn-register {
    width: 100%;
    padding: 11px;
    background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(63, 163, 77, 0.3);
    margin-top: 8px;
}

.btn-register:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(63, 163, 77, 0.4);
}

.btn-register:active {
    transform: translateY(0);
}

/* ===== ERROR MESSAGE ===== */
.alert-error {
    padding: 12px 15px;
    background: #ffeaea;
    border-left: 4px solid #f44336;
    color: #c3245d;
    border-radius: 4px;
    margin-bottom: 20px;
    font-weight: 500;
    font-size: 13px;
}

/* ===== FOOTER ===== */
.register-footer {
    text-align: center;
    margin-top: 20px;
    color: #999;
    font-size: 13px;
}

.register-footer a {
    color: var(--secondary);
    text-decoration: none;
    font-weight: 700;
    transition: 0.2s;
}

.register-footer a:hover {
    color: var(--primary);
    text-decoration: underline;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .register-grid {
        grid-template-columns: 1fr;
        min-height: auto;
    }
    
    .register-image-side {
        min-height: 250px;
        padding: 30px;
    }
    
    .register-image-side h2 {
        font-size: 24px;
    }
    
    .register-form-side {
        padding: 30px;
        max-height: none;
    }
}

</style>
</head>

<body>

<div class="register-wrapper">
    <div class="register-grid">
        
        <!-- LEFT SIDE -->
        <div class="register-image-side">
            <h2>🌾 Agri Supply Chain</h2>
            <p>Join the network and connect farmers and buyers through a reliable supply chain platform.</p>
        </div>
        
        <!-- RIGHT SIDE -->
        <div class="register-form-side">
            <div class="register-form-header">
                <h3>Register</h3>
                <p>Fill in your details to get started.</p>
            </div>

            <?php if (!empty($error)) { ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php } ?>

            <form method="post">

                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="name" class="form-control-custom" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control-custom" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control-custom" required>
                </div>

                <div class="form-group">
                    <label for="role">Register As</label>
                    <select id="role" name="role" class="form-control-custom" required>
                        <option value="">-- Select Role --</option>
                        <option value="farmer">👨‍🌾 Farmer</option>
                        <option value="buyer">🛒 Buyer</option>
                    </select>
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>

            </form>

            <div class="register-footer">
                Already have an account? <a href="login.php">Login</a>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>