<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}

require_once "../config/db.php";

// Fetch activity logs from DB
$activityLogs = $conn->query("SELECT a.*, u.fullname, u.role FROM activity_logs a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at ASC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Logs</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    
   <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>

    <div class="main">
        <h1>Recent Activity Logs</h1>

        <table class="logs">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Activity</th>
                    <th>Type</th>
                    <th>Related ID</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($log = $activityLogs->fetch_assoc()): ?>
                <tr>
                    <td><?= $log['fullname'] ?></td>
                    <td><?= $log['role'] ?></td>
                    <td><?= $log['activity'] ?></td>
                    <td><?= $log['type'] ?></td>
                    <td><?= $log['related_id'] ?? '-' ?></td>
                    <td><?= $log['created_at'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

     <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>
