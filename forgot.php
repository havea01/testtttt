<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="loginstyle/style.css">
</head>
<body>
  <div class="login-container">
    
     <img src="asserts/images/logo.png" alt="DPRTS Logo">
    <h2>Reset your password</h2>
    <a href="home.php" class="back-link">Back to sign in</a>
    <p>Enter your email address to receive a reset code.</p>

    <form method="POST" action="forgot_process.php">
      <input type="email" name="email" placeholder="you@example.com" required>
      <button type="submit">Send Reset Code</button>
    </form>
  </div>
   <link rel="stylesheet" href="asserts/CSS/style.css">
</body>
</html>
