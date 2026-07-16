// login.php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_POST['user_id'] ?? '';
    $password = $_POST['password'] ?? '';

    // Example authentication (replace with DB check)
    if ($user_id === "POL001" && $password === "password123") {
        $_SESSION['role'] = "police";
        header("Location: police_dashboard.php");
        exit;
    } elseif ($user_id === "INC001" && $password === "password123") {
        $_SESSION['role'] = "incharge";
        header("Location: incharge_dashboard.php");
        exit;
    } elseif ($user_id === "HQ001" && $password === "password123") {
        $_SESSION['role'] = "admin";
        header("Location: hq_dashboard.php");
        exit;
    } else {
        $error = "Invalid ID or password.";
    }
}
