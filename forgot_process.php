<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if user exists
    $result = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if ($row = mysqli_fetch_assoc($result)) {
        $userId = $row['id'];
        $code = rand(100000, 999999);

        // Save reset code
        mysqli_query($conn, "INSERT INTO verification_codes (user_id, code) VALUES ('$userId', '$code')");

        // Send email
        $subject = "Password Reset Code";
        $message = "Your password reset code is: $code";
        $headers = "From: noreply@reporttrack.pg";

        mail($email, $subject, $message, $headers);

        // Redirect to reset page
        header("Location: reset.php?email=$email");
        exit;
    } else {
        echo "Email not found. <a href='forgot.php'>Try again</a>";
    }
}
?>
