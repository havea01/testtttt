<?php
session_start();
include("../db_connect.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $admin_id = $_POST['admin_id'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT password FROM hq_admins WHERE admin_id = ?");
    $stmt->bind_param("s", $admin_id);
    $stmt->execute();
    $stmt->bind_result($hashed_password);

    if ($stmt->fetch()) {
        if (password_verify($password, $hashed_password)) {
            $_SESSION['role'] = "admin";
            $_SESSION['user'] = $admin_id;
            $success = true;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "HQ ID not found.";
    }

    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DPRTS Portal - HQ Login</title>
    <link rel="stylesheet" href="../asserts/css/style.css">
    
</head>
<body>
<?php if (!empty($success)): ?>
    <div class="loading-box" id="loading">
        <div class="spinner"></div>
        <p>Searching credentials...</p>
    </div>

    <div class="success-box" id="success" style="display:none;">
        <div class="tick">&#10004;</div>
        <p>Verifyed!</p>
        <p>Redirecting...</p>
    </div>

    <script>
        // Show spinner first, then success tick
        setTimeout(function(){
            document.getElementById("loading").style.display = "none";
            document.getElementById("success").style.display = "block";
        }, 2000); // 2 seconds "search"

        // Redirect after showing success
        setTimeout(function(){
            window.location.href = "../desboards/hq_dashboard.php";
        }, 5000); // 5 seconds total
    </script>
<?php else: ?>
    <!-- Normal login form -->
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
              <img src="../asserts/images/logo.png" alt="DPRTS Logo">
            </div>
            <h2>HQ/Admin Login</h2>
            <p>Sign in to continue</p>

            <form method="POST" action="HQlogin.php">
                <input type="text" name="admin_id" placeholder="Enter HQ ID" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Sign In</button>
            </form>

            <?php if (!empty($error)): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <div class="footer-links">
                <a href="../legal/terms.php">Terms of Service</a> |
                <a href="../legal/privacy.php">Privacy Policy</a>
            </div>
        </div>
    </div>
<?php endif; ?>
</body>
</html>
