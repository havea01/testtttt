<?php
session_start();
include("../db.php"); // adjust path if db.php is in project root

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $admin_id = $_POST['admin_id'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($admin_id) && !empty($password)) {
        // Hash the password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert into database
        $stmt = $conn->prepare("INSERT INTO hq_admins (admin_id, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $admin_id, $hashed_password);

        if ($stmt->execute()) {
            $success = "Admin account created successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "Please enter both Admin ID and Password.";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add HQ Admin</title>
    <link rel="stylesheet" href="../asserts/CSS/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Create HQ Admin</h2>
            <form method="POST" action="add_admin.php">
                <input type="text" name="admin_id" placeholder="Enter Admin ID" required>
                <input type="password" name="password" placeholder="Enter Password" required>
                <button type="submit">Add Admin</button>
            </form>

            <?php if (!empty($success)): ?>
                <p style="color:green;"><?= htmlspecialchars($success) ?></p>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <p style="color:red;"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
