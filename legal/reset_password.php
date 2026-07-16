<?php
session_start();
include("../db_connect.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($new_password === $confirm_password) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE police_users SET password = ?, force_reset = 0 WHERE Police_id = ?");
        $stmt->bind_param("ss", $hashed, $_SESSION['user']);
        $stmt->execute();

        // After reset, send to dashboard
        header("Location: ../desboards/police_dashboard.php");
        exit;
    } else {
        $error = "Passwords do not match.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h2>Reset Your Password</h2>
    <form method="POST">
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Update Password</button>
    </form>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>
