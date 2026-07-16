<?php
session_start();
include __DIR__ . '/../db_connect.php'; // ensure path is correct

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inchargeId = $_POST['userId'] ?? '';
    $password   = $_POST['password'] ?? '';

    // Fetch officer details from DB
    $stmt = $conn->prepare("SELECT full_name, station, password, last_login 
                            FROM incharge_users WHERE Incharge_ID = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $inchargeId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Store officer details in session
            $_SESSION['role'] = "incharge";
            $_SESSION['incharge_id'] = $inchargeId;
            $_SESSION['officer_name'] = $row['full_name'];
            $_SESSION['station'] = $row['station'];
            $_SESSION['last_login'] = $row['last_login']; // previous login time

            // Update last login in DB
            $update = $conn->prepare("UPDATE incharge_users SET last_login = NOW() WHERE Incharge_ID = ?");
            if ($update) {
                $update->bind_param("s", $inchargeId);
                $update->execute();
                $update->close();
            }

            header("Location: ../desboards/incharge_dashboard.php");
            exit();
        } else {
            echo "<p style='color:red;'>Invalid password.</p>";
        }
    } else {
        echo "<p style='color:red;'>Invalid Incharge ID.</p>";
    }

    $stmt->close();
}
?>
