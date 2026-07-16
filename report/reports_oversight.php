<?php
session_start();
include ('../db_connect.php'); // adjust path to your db connection

// Fetch all reports
$reports = mysqli_query($conn, "SELECT id, ob_no, title, officer, due_date, status FROM reports ORDER BY due_date ASC");
if (!$reports) {
    die("Reports query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reports Oversight</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="container mt-4">

    <h3><i class="fa fa-check-square"></i> Reports Oversight</h3>
    <hr>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>OB No</th>
                <th>Title</th>
                <th>Officer</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Oversight Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($reports) > 0): ?>
                <?php while($r = mysqli_fetch_assoc($reports)): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['ob_no']) ?></td>
                        <td><?= htmlspecialchars($r['title']) ?></td>
                        <td><?= htmlspecialchars($r['officer']) ?></td>
                        <td><?= htmlspecialchars($r['due_date']) ?></td>
                        <td>
                            <?php if ($r['status'] == 'pending'): ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php elseif ($r['status'] == 'recorded'): ?>
                                <span class="badge bg-info">Recorded</span>
                            <?php elseif ($r['status'] == 'completed'): ?>
                                <span class="badge bg-success">Completed</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= htmlspecialchars($r['status']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="view_report.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fa fa-eye"></i> View
                            </a>
                            <a href="approve_report.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-success">
                                <i class="fa fa-check"></i> Approve
                            </a>
                            <a href="reject_report.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger">
                                <i class="fa fa-times"></i> Reject
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No reports found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
