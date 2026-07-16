<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // replace with password_hash in production

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    if ($row = mysqli_fetch_assoc($result)) {
        if (isset($row['verified']) && $row['verified'] == 0) {
            // Store session values
            $_SESSION['user_id']    = $row['id'];
            $_SESSION['user_name']  = $row['name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['role']       = $row['role'];

            header("Location: dashboard.php");
            exit;
        } else {
            header("Location: verify.php?email=" . urlencode($email));
            exit;
        }
    } else {
        echo "Invalid email or password. <a href='index.php'>Try again</a>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Verify Email</title>
  <link rel="stylesheet" href="loginstyle/style.css">
</head>
<body>
  <div class="login-container">
    <a href="index.php" class="back-link">Back to sign in</a>
    <img src="logo.png" class="logo">
    <h2>Verify your email</h2>
    <p>We’ve sent a 6-digit code to <?php echo htmlspecialchars($_GET['email']); ?></p>

   <form method="POST" action="verify.php">
  <input type="hidden" name="email" value="<?php echo htmlspecialchars($_GET['email']); ?>">
  <input type="text" name="digit1" maxlength="1" required>
  <input type="text" name="digit2" maxlength="1" required>
  <input type="text" name="digit3" maxlength="1" required>
  <input type="text" name="digit4" maxlength="1" required>
  <input type="text" name="digit5" maxlength="1" required>
  <input type="text" name="digit6" maxlength="1" required>
  <button type="submit">Verify email</button>
</form>

    <div class="links">
      <a href="resend.php?email=<?php echo $_GET['email']; ?>">Didn’t receive the code? Resend</a>
    </div>
  </div>
</body>
</html>

