<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}

require_once "../config/db.php";

// Get all issued attestations with student info, batch, and template
$attestations = $conn->query("
    SELECT ia.*, s.fullname, b.name AS batch_name
    FROM issued_attestations ia
    LEFT JOIN students s ON ia.student_id = s.id
    LEFT JOIN batches b ON s.batch_id = b.id
    ORDER BY ia.id ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Issued Attestations</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php include __DIR__ . "/../includes/sidebar.php"; ?>

<h1 style="text-align:center;">Issued Attestations</h1>

<table class="attest">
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
                <td><?= $att['printed'] === 'yes' ? 'Yes' : 'No' ?></td>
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