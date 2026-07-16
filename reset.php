<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enter Reset Code</title>
  <link rel="stylesheet" href="loginstyle/style.css">
</head>
<body>
  <div class="login-container">
    <h2>Enter Reset Code</h2>
    <p>We’ve sent a 6-digit code to <?php echo htmlspecialchars($_GET['email']); ?></p>

    <form method="POST" action="reset_process.php">
      <input type="hidden" name="email" value="<?php echo $_GET['email']; ?>">
      <input type="text" name="code" placeholder="6-digit code" maxlength="6" required>
      <input type="password" name="new_password" placeholder="New password" required>
      <button type="submit">Reset Password</button>
    </form>
  </div>
</body>
</html>
