<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}

require_once "../config/db.php";

//system summary cards
$totalStudents = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$totalBatches = $conn->query("SELECT COUNT(*) as count FROM batches")->fetch_assoc()['count'];
$totalAttestationsIssued = $conn->query("SELECT COUNT(*) as count FROM issued_attestations")->fetch_assoc()['count'];
$totalAttestationsPrinted = $conn->query("SELECT COUNT(*) as count FROM issued_attestations WHERE printed=1")->fetch_assoc()['count'];

$latestStudents = $conn->query("SELECT s.*, b.name as batch_name FROM students s LEFT JOIN batches b ON s.batch_id = b.id ORDER BY s.id ASC LIMIT 5");

$attestations = $conn->query("SELECT ia.*, s.fullname, b.name as batch_name, t.name as template_title FROM issued_attestations ia LEFT JOIN students s ON ia.student_id = s.id LEFT JOIN batches b ON s.batch_id = b.id LEFT JOIN templates t ON ia.template_id = t.id ORDER BY ia.created_at ASC LIMIT 5");

$activityLogs = $conn->query("SELECT a.*, u.fullname, u.role FROM activity_logs a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at ASC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>
    
    <h1> Welcome Admin</h1>
    <p>Overview of the Internship Attestation Generation System </p>

   <h2>System Summary</h2>
    <div class="system-summary-grid">
    <div class="card">
        <a href="studtable.php">Total Students</a>
        <p><?= $totalStudents ?></p>
    </div>
    <div class="card">
        <a href="batch.php">Total Batches</a>
        <p><?= $totalBatches ?></p>
    </div>
    <div class="card">
        <a href="attest_view.php">Attestations Issued</a>
        <p><?= $totalAttestationsIssued ?></p>
    </div>
    <div class="card">
        <a href="attest_view.php">Attestations Printed</a>
        <p><?= $totalAttestationsPrinted ?></p>
    </div>
</div>
   
    <h2>Latest Student Registrations</h2>
        <table border="1" cellpadding="8" cellspacing="0" class="recentstud">
        
        <tr>
            <th>Full Name</th>
            <th>Email</th>
            <th>Matricule</th>
            <th>Batch</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
        </tr>
        <?php while($student = $latestStudents->fetch_assoc()): ?>
        <tr>
            <td><?= $student['fullname'] ?></td>
            <td><?= $student['email'] ?></td>
            <td><?= $student['matricule'] ?></td>
            <td><?= $student['batch_name'] ?></td>
            <td><?= $student['startdate'] ?></td>
            <td><?= $student['enddate'] ?></td>
            <td>Registered</td>
        </tr>
        <?php endwhile; ?>
                
    </table>

    <h2>Attestation Tracking</h2>
    <table width="100%" border="1" cellpadding="8" cellspacing="0" class="recentattest">
        <tr>
            <th>Student</th>
            <th>Batch</th>
            <th>Template Used</th>
            <th>Date Generated</th>
            <th>Date Printed</th>
            <th>Status</th>
        </tr>
        <?php while($att = $attestations->fetch_assoc()): ?>
        <tr>
            <td><?= $att['fullname'] ?></td>
            <td><?= $att['batch_name'] ?></td>
            <td><?= $att['template_title'] ?></td>
            <td><?= $att['issue_date'] ?></td>
            <td><?= $att['printed'] ? $att['created_at'] : '---' ?></td>
            <td><?= $att['printed'] ? 'Printed' : 'Issued' ?></td>
        </tr>
        <?php endwhile; ?>

    </table>


    <h2>Recent Activity Logs</h2>
    <table width="100%" border="1" cellpadding="8" cellspacing="0" class="logs">
        <tr>
            <th>User</th>
            <th>Role</th>
            <th>Activity</th>
            <th>Date</th>
        </tr>
        <?php while($log = $activityLogs->fetch_assoc()): ?>
        <tr>
            <td><?= $log['fullname'] ?></td>
            <td><?= $log['role'] ?></td>
            <td><?= $log['activity'] ?></td>
            <td><?= $log['created_at'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>


    <h2>Quick Actions</h2>
    <ul type="disc">
        <li><a href="generate_attest.php" class="links">Generate Attestation</a></li>
        <li><a href="templates.php" class="links">Manage Templates</a></li>
        <li><a href="studtable.php" class="links">View All Students</a></li>
        <li><a href="reports.php" class="links">Generate Reports</a></li>
    </ul>


 <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>
