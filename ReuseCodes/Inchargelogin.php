<?php
// inchargelogin.php
session_start();

// Handle form submission (basic example)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $police_id = $_POST['police_id'] ?? '';
    $password = $_POST['password'] ?? '';

    // TODO: Add authentication logic here (e.g., check against database)
    if ($police_id === "RPNGC001" && $password === "password123") {
        $_SESSION['user'] = $police_id;
        header("Location: ../desboards/incharge_dashboard.php");
        exit;
    } else {
        $error = "Invalid Police ID or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DPRTS Portal - Login</title>
    <link rel="stylesheet" href="../asserts/css/style.css">
    <!-- Google Identity Services -->
    
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <img src="../asserts/images/logo.png" alt="DPRTS Logo">
            </div>
            <h2>Welcome to DPRTS Portal</h2>
            <p>Sign in to continue</p>

            <!-- Google login button -->
            <div id="g_id_onload"
                 data-client_id="YOUR_GOOGLE_CLIENT_ID"
                 data-login_uri="http://localhost/yourapp/callback.php"
                 data-auto_prompt="true">
            </div>
            <div class="g_id_signin"
                 data-type="standard"
                 data-shape="rectangular"
                 data-theme="outline"
                 data-text="signin_with"
                 data-size="large">
            </div>

            <!-- Divider -->
         

            <!-- Police ID/password form -->
            <form method="POST" action="login.php">
                <input type="text" name="Incharge_id" placeholder="Enter Incharge ID" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Sign In</button>
            </form>

            <?php if (!empty($error)): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <div class="links">
                <a href="../forgot.php">Forgot password?</a>
               
                <div class="footer-links">
                    <a href="../legal/terms.php">Terms of Service</a>
                    <span>|</span>
                    <a href="../legal/privacy.php">Privacy Policy</a>
                </div>
            </div>
        </div>
    </div>
    

      <link rel="stylesheet" href="../asserts/CSS/style.css">
      
</body>
</html>

    







