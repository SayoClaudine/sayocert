
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}

require_once "../config/db.php";

// System summary counts
$totalStudents = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];

$totalBatches = $conn->query("SELECT COUNT(*) as count FROM batches")->fetch_assoc()['count'];

$totalAttestationsIssued = $conn->query("SELECT COUNT(*) as count FROM issued_attestations")->fetch_assoc()['count'];

$totalAttestationsPrinted = $conn->query("SELECT COUNT(*) as count FROM issued_attestations WHERE printed='yes'")->fetch_assoc()['count'];

$totalCategories = $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];

$totalSpecialties = $conn->query("SELECT COUNT(*) as count FROM specialties")->fetch_assoc()['count'];

$totalTemplates = $conn->query("SELECT COUNT(*) as count FROM template")->fetch_assoc()['count'];

$latestStudents = $conn->query("SELECT s.*, b.name AS batch_name FROM students s LEFT JOIN batches b ON s.batch_id = b.id ORDER BY s.id ASC LIMIT 5");


// Attestations count
$issuedCount = $conn->query("SELECT COUNT(*) as count FROM issued_attestations")->fetch_assoc()['count'];
$printedCount = $conn->query("SELECT COUNT(*) as count FROM issued_attestations WHERE printed='yes'")->fetch_assoc()['count'];

$attestations = $conn->query("SELECT ia.*, s.fullname, b.name AS batch_name FROM issued_attestations ia LEFT JOIN students s ON ia.student_id = s.id LEFT JOIN batches b ON s.batch_id = b.id ORDER BY ia.id ASC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

    <h1>Welcome Admin</h1>
    <p>Overview of the Internship Attestation Generation System</p>

  
    <h2>System Summary</h2>
    <div class="system-summary-grid">
        <div class="card"><a href="studtable.php">Total Students</a><p><?= $totalStudents ?></p></div>
        <div class="card"><a href="batch.php">Total Batches</a><p><?= $totalBatches ?></p></div>
        <div class="card"><a href="attest_view.php">Attestations Issued</a><p><?= $totalAttestationsIssued ?></p></div>
        <div class="card"><a href="attest_view.php">Attestations Printed</a><p><?= $totalAttestationsPrinted ?></p></div>
        <div class="card"><a href="category.php">Total Categories</a><p><?= $totalCategories ?></p></div>
        <div class="card"><a href="specialty.php">Total Specialties</a><p><?= $totalSpecialties ?></p></div>
        <div class="card"><a href="templates.php">Total Templates</a><p><?= $totalTemplates ?></p></div>
    </div>

    <h2>Latest Student Registrations</h2>
    <table class="recentstud">
        <tr>
            <th>Full Name</th>
            <th>Email</th>
            <th>Matricule</th>
            <th>Batch</th>
        </tr>
        <?php while($student = $latestStudents->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($student['fullname']) ?></td>
            <td><?= htmlspecialchars($student['email']) ?></td>
            <td><?= htmlspecialchars($student['matricule']) ?></td>
            <td><?= htmlspecialchars($student['batch_name'] ?? 'N/A') ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Attestation Tracking -->
    <h2>Attestation Tracking</h2>
    <table class="recentattest">
        <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Batch Name</th>
            <th>Template ID</th>
            <th>Date Issued</th>
            <th>Printed Status</th>
        </tr>
        <?php if ($attestations->num_rows > 0): ?>
            <?php while ($att = $attestations->fetch_assoc()): ?>
                <tr>
                    <td><?= $att['id'] ?></td>
                    <td><?= htmlspecialchars($att['fullname']) ?></td>
                    <td><?= htmlspecialchars($att['batch_name'] ?? 'N/A') ?></td>
                    <td><?= $att['template_id'] ?></td>
                    <td><?= $att['date_issued'] ?></td>
                    <td><?= $att['printed'] === 'yes' ? 'Printed' : 'Issued' ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No attestations issued yet.</td>
            </tr>
        <?php endif; ?>
    </table>
      

    <?php include __DIR__ . "/../includes/footer.php"; ?>
</body>
</html>

