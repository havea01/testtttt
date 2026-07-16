<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Sign Up</title>
  <link rel="stylesheet" href="loginstyle/style.css">
</head>
<body>
  <div class="login-container">
    
    <h2>Royal Papua New Guinea Constabulary</h2>
    
  <div class="login-container">
    <h3>Create Account</h3>
<p>
    <form method="POST" action="../HQlogin.php">
  <input type="text" name="Full name" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="you@example.com" required>
  
  <!-- First password field -->
  <input type="password" name="password" placeholder="Enter Your password" required>
  
  <!-- Second password field (different name) -->
  <input type="password" name="confirm_password" placeholder="Confirm Your password" required>
  
  <button type="submit">Sign Up</button>
</form>

    <div class="links">
      <a href="officelogin/HQlogin.php">Already have an account? Sign in</a>
    </div>
  </div>
</div>
<link rel="stylesheet" href="asserts/CSS/style.css">
</body>
</html>
