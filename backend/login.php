<?php
session_start();
include("db.php");

$emails = array();
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['get_emails'])) {
    $sql = "SELECT DISTINCT email FROM users ORDER BY email ASC";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $emails[] = $row['email'];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($emails);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users 
            WHERE email='$email' AND password='$password'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $row = $result->fetch_assoc();
        $_SESSION["user_id"] = $row["id"];
        $_SESSION["role"] = $row["role"];

        if ($row["role"] == "farmer")
            header("Location: farmer.php");
        elseif ($row["role"] == "buyer")
            header("Location: buyer.php");
        else
            header("Location: admin_dashboard.php");

        exit();
    } else {
        $error = "Invalid Email or Password ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Agri Supply Chain — Login</title>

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

/* ===== LOGIN CONTAINER ===== */
.login-wrapper {
    width: 100%;
    max-width: 900px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
}

.login-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    min-height: 500px;
}

/* ===== LEFT SIDE ===== */
.login-image-side {
    background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px;
    color: white;
    text-align: center;
}

.login-image-side h2 {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.3;
}

.login-image-side p {
    font-size: 16px;
    opacity: 0.9;
    margin: 0;
}

/* ===== RIGHT SIDE ===== */
.login-form-side {
    padding: 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-form-header {
    margin-bottom: 35px;
}

.login-form-header h3 {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 10px;
}

.login-form-header p {
    color: #999;
    font-size: 14px;
}

/* ===== FORM ELEMENTS ===== */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 8px;
    font-size: 14px;
}

.form-control-custom {
    width: 100%;
    padding: 11px 14px;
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

/* ===== INPUT WRAPPER FOR SUGGESTIONS ===== */
.input-wrapper {
    position: relative;
    margin-bottom: 20px;
}

.suggestions-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border-radius: 8px;
    max-height: 150px;
    overflow-y: auto;
    display: none;
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    z-index: 1000;
    margin-top: 5px;
    border: 1px solid #e0e0e0;
}

.suggestions-list.show {
    display: block;
}

.suggestion-item {
    padding: 10px 14px;
    color: var(--text-dark);
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    font-weight: 500;
    font-size: 13px;
    transition: all 0.2s;
}

.suggestion-item:last-child {
    border-bottom: none;
}

.suggestion-item:hover {
    background: var(--bg-light);
    color: var(--secondary);
    padding-left: 18px;
}

/* ===== BUTTON ===== */
.btn-login {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(63, 163, 77, 0.3);
    margin-top: 10px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(63, 163, 77, 0.4);
}

.btn-login:active {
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
    font-size: 14px;
}

/* ===== FOOTER ===== */
.login-footer {
    text-align: center;
    margin-top: 25px;
    color: #999;
    font-size: 14px;
}

.login-footer a {
    color: var(--secondary);
    text-decoration: none;
    font-weight: 700;
    transition: 0.2s;
}

.login-footer a:hover {
    color: var(--primary);
    text-decoration: underline;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .login-grid {
        grid-template-columns: 1fr;
        min-height: auto;
    }
    
    .login-image-side {
        min-height: 250px;
        padding: 30px;
    }
    
    .login-image-side h2 {
        font-size: 24px;
    }
    
    .login-form-side {
        padding: 40px 30px;
    }
}

</style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-grid">
        
        <!-- LEFT SIDE -->
        <div class="login-image-side">
            <h2>🌾 Agri Supply Chain</h2>
            <p>Smart Agricultural Marketplace connecting Farmers & Buyers Directly</p>
        </div>
        
        <!-- RIGHT SIDE -->
        <div class="login-form-side">
            <div class="login-form-header">
                <h3>Login</h3>
                <p>Use your registered email and password.</p>
            </div>

            <?php
            if (!empty($error))
                echo "<div class='alert-error'>$error</div>";
            ?>

            <form method="post" autocomplete="off">

                <div class="input-wrapper">
                    <label for="emailInput">Email</label>
                    <input type="email" id="emailInput" name="email" class="form-control-custom" autocomplete="off" required>
                    <div id="emailSuggestions" class="suggestions-list"></div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control-custom" autocomplete="off" required>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

            </form>

            <div class="login-footer">
                New here? <a href="register.php">Create an account</a>
            </div>
        </div>

    </div>

<script>
// Clear all form fields on page load to prevent auto-fill
window.addEventListener('load', function() {
    document.getElementById('emailInput').value = '';
    document.getElementById('password').value = '';
});

let allEmails = [];

async function loadEmails() {
    try {
        const response = await fetch('login.php?get_emails=1');
        allEmails = await response.json();
    } catch (error) {
        console.error('Error loading emails:', error);
    }
}

const emailInput = document.getElementById('emailInput');
const suggestionsContainer = document.getElementById('emailSuggestions');

emailInput.addEventListener('input', function() {
    const value = this.value.toLowerCase();
    
    if (value.length === 0) {
        suggestionsContainer.classList.remove('show');
        suggestionsContainer.innerHTML = '';
        return;
    }
    
    const filtered = allEmails.filter(email => 
        email.toLowerCase().startsWith(value)
    );
    
    if (filtered.length === 0) {
        suggestionsContainer.classList.remove('show');
        suggestionsContainer.innerHTML = '';
        return;
    }
    
    suggestionsContainer.innerHTML = filtered.map(email => 
        `<div class="suggestion-item" onclick="selectEmail('${email}')">${email}</div>`
    ).join('');
    
    suggestionsContainer.classList.add('show');
});

function selectEmail(email) {
    emailInput.value = email;
    suggestionsContainer.classList.remove('show');
    suggestionsContainer.innerHTML = '';
    document.querySelector('input[name="password"]').focus();
}

document.addEventListener('click', function(e) {
    if (e.target !== emailInput && e.target !== suggestionsContainer) {
        suggestionsContainer.classList.remove('show');
    }
});

loadEmails();
</script>

</body>
</html>


<script>
let allEmails = [];

// Load all registered emails when page loads
async function loadEmails() {
    try {
        const response = await fetch('login.php?get_emails=1');
        allEmails = await response.json();
    } catch (error) {
        console.error('Error loading emails:', error);
    }
}

// Filter and show email suggestions
const emailInput = document.getElementById('emailInput');
const suggestionsContainer = document.getElementById('emailSuggestions');

emailInput.addEventListener('input', function() {
    const value = this.value.toLowerCase();
    
    if (value.length === 0) {
        suggestionsContainer.classList.remove('show');
        suggestionsContainer.innerHTML = '';
        return;
    }
    
    const filtered = allEmails.filter(email => 
        email.toLowerCase().startsWith(value)
    );
    
    if (filtered.length === 0) {
        suggestionsContainer.classList.remove('show');
        suggestionsContainer.innerHTML = '';
        return;
    }
    
    suggestionsContainer.innerHTML = filtered.map(email => 
        `<div class="suggestion-item" onclick="selectEmail('${email}')">${email}</div>`
    ).join('');
    
    suggestionsContainer.classList.add('show');
});

// Select email from suggestion
function selectEmail(email) {
    emailInput.value = email;
    suggestionsContainer.classList.remove('show');
    suggestionsContainer.innerHTML = '';
    document.querySelector('input[name="password"]').focus();
}

// Close suggestions when clicking outside
document.addEventListener('click', function(e) {
    if (e.target !== emailInput && e.target !== suggestionsContainer) {
        suggestionsContainer.classList.remove('show');
    }
});

// Load emails on page load
loadEmails();
</script>

</body>
</html>