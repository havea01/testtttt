<?php
include 'db.php';

$email = $_GET['email'];
$result = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if ($row = mysqli_fetch_assoc($result)) {
    $userId = $row['id'];
    $code = rand(100000, 999999);

    // Update code
    mysqli_query($conn, "UPDATE verification_codes SET code='$code' WHERE user_id='$userId'");

    // Send email
    $subject = "Resend Verification Code";
    $message = "Your new verification code is: $code";
    $headers = "From: noreply@reporttrack.pg";

    mail($email, $subject, $message, $headers);

    echo "Code resent! <a href='verify.php?email=$email'>Go back</a>";
} else {
    echo "Email not found.";
}
?>
