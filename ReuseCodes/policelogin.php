<?php
// policelogin.php
session_start();
include("../db_connect.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $police_id = trim($_POST['police_id'] ?? '');
    $password  = trim($_POST['password'] ?? '');

    $stmt = $conn->prepare("SELECT password, force_reset FROM police_users WHERE Police_id = ?");
    $stmt->bind_param("s", $police_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed_password, $force_reset);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user'] = $police_id;
            $_SESSION['role'] = "police";

            // ✅ Check if password reset is required
            if ($force_reset == 1) {
                header("Location: ../legal/reset_password.php");
            } else {
                header("Location: ../desboards/police_dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid Police ID or password.";
        }
    } else {
        $error = "Police ID not found.";
    }

    $stmt->close();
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
          <form method="POST" action="policelogin.php">

                <input type="text" name="police_id" placeholder="Enter Police ID" required>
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
     
</body>
</html>

    







