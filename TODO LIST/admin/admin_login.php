<?php
session_start();
include('../db_connect.php'); // Assuming db_connect.php is one level up

$error = "";

// Default admin (optional)
$default_admin_email = "admin@example.com";
$default_admin_password = "admin123";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize input
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check admin from database
    $sql = "SELECT * FROM admin WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            // Admin authenticated via DB
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_logged_in'] = true;

            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Incorrect email or password.";
        }

    } else {

        // Allow TEMPORARY default login (SECURITY WARNING: REMOVE THIS BLOCK IN PRODUCTION)
        if ($email === $default_admin_email && $password === $default_admin_password) {
            $_SESSION['admin_id'] = 1;
            $_SESSION['admin_name'] = "Default Admin";
            $_SESSION['admin_logged_in'] = true;

            header("Location: admin_dashboard.php");
            exit();
        }

        $error = "Incorrect email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - To-Do List</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

body {
    height: 100vh;
    background-image: url("../IMG/image.png");
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    position: relative;
}

.login-container {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 40px;
    width: 400px;
    text-align: center;
    box-shadow: 0 0 20px rgba(0,0,0,0.2);
    animation: fadeInUp 1s ease;
    position: relative;
}

@keyframes fadeInUp {
    0% { transform: translateY(40px); opacity: 0; }
    100% { transform: translateY(0); opacity: 1; }
}

.logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    background: rgba(255,255,255,0.1);
    border-radius: 15px;
    padding: 10px 20px;
    margin-bottom: 20px;
    animation: bounceIn 1.2s ease;
}

/* Updated path for logo image */
.logo img {
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.logo h2 {
    color: #9cd3ff;
    font-size: 32px;
    font-weight: bold;
    margin-top: 10px;
    text-align: center;
    letter-spacing: 1px;
}

@keyframes bounceIn {
    0% { transform: scale(0.8); opacity: 0; }
    50% { transform: scale(1.1); opacity: 1; }
    100% { transform: scale(1); }
}

.welcome {
    font-size: 1rem;
    margin-bottom: 20px;
    color: #ddd;
    animation: fadeIn 2s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.form-group {
    margin-bottom: 20px;
    text-align: left;
}

label {
    font-size: 0.9rem;
    margin-bottom: 5px;
    display: block;
}

input {
    width: 100%;
    padding: 10px 12px;
    border: none;
    border-radius: 8px;
    outline: none;
    font-size: 1rem;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    transition: background 0.3s ease;
}

input::placeholder { color: #ccc; }
input:focus { background: rgba(255, 255, 255, 0.35); }

.intro-text { margin-bottom: 15px; font-weight: bold; }


.btn {
    width: 100%;
    background: #7209b7; 
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn:hover {
    background: #fe6ef5ff;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(167, 41, 245, 0.3);
}

.footer-text { margin-top: 15px; font-size: 0.9rem; }
.footer-text a { color: #a6e1fa; text-decoration: none; }
.footer-text a:hover { text-decoration: underline; }


.error { color: #ff4c4c; margin-bottom: 15px; text-align:center; font-weight:bold; }

/

@media (max-width: 400px) {
    .login-container { width: 90%; padding: 30px 20px; }
}

</style>
</head>

<body>
    <div class="login-container">
        <div class="logo">
            <img src="../IMG/logo image.png" alt="To-Do List Logo"> 
            <h2>Admin Panel</h2> 
        </div>

        <div class="welcome">
            <p class="intro-text">Administrator Sign In</p>
        </div>

        <?php if ($error != ''): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Enter Admin Email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Enter Admin Password" required>
            </div>

            <button type="submit" class="btn"><i class="fa fa-lock"></i> Admin Login</button>
        </form>

        <div class="footer-text">
            <a href="../login.php"><i class="fa-solid fa-user"></i> Back to User Login</a>
        </div>
    </div>
</body>
</html>