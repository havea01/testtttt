<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = $_POST['digit1'].$_POST['digit2'].$_POST['digit3'].$_POST['digit4'].$_POST['digit5'].$_POST['digit6'];
    $email = $_SESSION['pending_email'];

    $query = "SELECT u.id FROM users u 
              JOIN verification_codes v ON u.id=v.user_id 
              WHERE u.email=? AND v.code=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $code);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Mark user as verified
        $update = $conn->prepare("UPDATE users SET verified=1 WHERE email=?");
        $update->bind_param("s", $email);
        $update->execute();
        $success = "Email verified successfully!";
    } else {
        $error = "Invalid code!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DPRTS Portal - Verify Email</title>
  <style>
    
  </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <img src="emblem.png" alt="Police Emblem">
            </div>
            <h2>Welcome to DPRTS Portal</h2>
            <p>Enter your 6‑digit verification code</p>

            <form method="POST">
                <div class="code-inputs">
                    <input type="text" name="digit1" maxlength="1" required>
                    <input type="text" name="digit2" maxlength="1" required>
                    <input type="text" name="digit3" maxlength="1" required>
                    <input type="text" name="digit4" maxlength="1" required>
                    <input type="text" name="digit5" maxlength="1" required>
                    <input type="text" name="digit6" maxlength="1" required>
                </div>
                <button type="submit" class="btn">Verify</button>
            </form>
        </div>
    </div>
</body>
</html>
