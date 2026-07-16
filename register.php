<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {  die("Passwords do not match. <a href='signup.php'>Try again</a>");
    }
    $hashed = md5($password);
    // Insert user
    $insertUser = "INSERT INTO users (name, email, password, role, verified) 
                   VALUES ('$name', '$email', '$hashed', 'citizen', 0)";
    if (mysqli_query($conn, $insertUser)) {
        $userId = mysqli_insert_id($conn);

        // Generate code
        $code = rand(100000, 999999);

        // Save code
        $insertCode = "INSERT INTO verification_codes (user_id, code) 
                       VALUES ('$userId', '$code')";
        mysqli_query($conn, $insertCode);

        // Send email
        $subject = "Verify your PNG ReportTrack account";
        $message = "Your verification code is: $code";
        $headers = "From: noreply@reporttrack.pg";

        mail($email, $subject, $message, $headers);

        // Redirect to verify page
        header("Location: verify.php?email=$email");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
