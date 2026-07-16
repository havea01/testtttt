<?php
session_start();
include('../db_connect.php'); // adjust path to your db connection

// Fetch contacts
$contacts = mysqli_query($conn, "SELECT * FROM contacts ORDER BY name ASC");
if (!$contacts) {
    die("Contacts query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contacts</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="container mt-4">

    <h3><i class="fa fa-users"></i> Contacts</h3>
    <hr>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($contacts) > 0): ?>
                <?php while($c = mysqli_fetch_assoc($contacts)): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td><?= htmlspecialchars($c['phone']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td><?= htmlspecialchars($c['role']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No contacts found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
