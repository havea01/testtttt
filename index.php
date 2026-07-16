<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://accounts.google.com/gsi/client" async defer></script>
  <title>PNG ReportTrack</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-container">
    <img src="asserts/images/logo.png" alt="PNG ReportTrack Logo" class="logo">
    <h2>Welcome to PNG Police Report Trackig System</h2>
    <p>Sign in to continue</p>

    <button class="google-btn">Continue with Google</button>

    <div class="divider">OR</div>

    <form method="POST" action="login.php">
      <input type="email" name="email" placeholder="you@example.com" required>
      <input type="password" name="password" placeholder="••••••••" required>
      <button type="submit">Sign in</button>
    </form>

    <div class="links">
      <a href="forgot.php">Forgot password?</a>
      <a href="signup.php">Need an account? Sign up</a>
    </div>
 

 <div class="footer-links">
      <a href="legal/terms.php">Terms of Service</a>
      <span>|</span>
      <a href="legal/privacy.php">Privacy Policy</a>
    </div>
</div>
</body>
</html>



