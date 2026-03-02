<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authentication/login.php");
    exit;
}

require_once "../config/db.php";

// All attestations with student, batch, template info
$generatedAttestations = $conn->query("
    SELECT ia.*, s.fullname, b.name as batch_name, t.name as template_title 
    FROM issued_attestations ia 
    LEFT JOIN students s ON ia.student_id = s.id 
    LEFT JOIN batches b ON s.batch_id = b.id 
    LEFT JOIN templates t ON ia.template_id = t.id 
    ORDER BY ia.id DESC
");

// Only printed
$printedAttestations = $conn->query("
    SELECT ia.*, s.fullname, b.name as batch_name, t.name as template_title 
    FROM issued_attestations ia 
    LEFT JOIN students s ON ia.student_id = s.id 
    LEFT JOIN batches b ON s.batch_id = b.id 
    LEFT JOIN templates t ON ia.template_id = t.id 
    WHERE ia.printed = 1 
    ORDER BY ia.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Issued Attestations</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php include __DIR__ . "/../includes/sidebar.php"; ?>

<h1>All Generated Attestations</h1>

<table class="attest">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Batch</th>
        <th>Template Used</th>
        <th>Date Generated</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php while ($att = $generatedAttestations->fetch_assoc()): ?>
    <tr>
        <td><?= $att['id'] ?></td>
        <td><?= htmlspecialchars($att['fullname']) ?></td>
        <td><?= htmlspecialchars($att['batch_name']) ?></td>
        <td><?= htmlspecialchars($att['template_id']) ?></td>
        <td><?= !empty($att['issue_date']) ? $att['issue_date'] : $att['created_at'] ?></td>
        <td><?= (int)$att['printed'] === 1 ? 'Printed' : 'Not Printed' ?></td>
        <td>
            <a class="view-btn" href="view_attestation.php?id=<?= $att['id'] ?>" target="_blank">View</a>
            <a class="delete-btn" href="delete_attestation.php?id=<?= $att['id'] ?>" onclick="return confirm('Are you sure you want to delete this attestation?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h2>Printed Attestations</h2>

<table class="attest">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Batch</th>
        <th>Template Used</th>
        <th>Date Generated</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php while ($att = $printedAttestations->fetch_assoc()): ?>
    <tr>
        <td><?= $att['id'] ?></td>
        <td><?= htmlspecialchars($att['fullname']) ?></td>
        <td><?= htmlspecialchars($att['batch_name']) ?></td>
        <td><?= htmlspecialchars($att['template_id']) ?></td>
        <td><?= !empty($att['issue_date']) ? $att['issue_date'] : $att['created_at'] ?></td>
        <td>Printed</td>
        <td>
            <a class="view-btn" href="view_attestation.php?id=<?= $att['id'] ?>" target="_blank">View</a>
            <a class="delete-btn" href="delete_attestation.php?id=<?= $att['id'] ?>" onclick="return confirm('Are you sure you want to delete this attestation?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include __DIR__ . "/../includes/footer.php"; ?>
</body>
</html>

