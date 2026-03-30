<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_GET['batch_id'])) {
    header("Location: batch.php");
    exit;
}
$batch_id = intval($_GET['batch_id']);
$success = $error = "";

$batchStmt = $conn->prepare("
    SELECT b.name AS batch_name, c.name AS category_name, s.name AS specialty_name 
    FROM batches b 
    JOIN categories c ON b.category_id = c.id 
    JOIN specialties s ON b.specialty_id = s.id 
    WHERE b.id = ?
");
$batchStmt->bind_param("i", $batch_id);
$batchStmt->execute();
$batchInfo = $batchStmt->get_result()->fetch_assoc();
$batchStmt->close();

if (!$batchInfo) {
    header("Location: batch.php");
    exit;
}

if (isset($_GET['delete'])) {
    $student_id = intval($_GET['delete']);
    $delStmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $delStmt->bind_param("i", $student_id);
    if ($delStmt->execute()) {
        $success = "Student deleted successfully.";
    } else {
        $error = "Failed to delete student.";
    }
    $delStmt->close();
}

$sql = "SELECT id, fullname, email, matricule FROM students WHERE batch_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $batch_id);
$stmt->execute();
$students = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Batch Students & Attestations</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>

<h2>Batch Details</h2>
<p><strong>Batch:</strong> <?= htmlspecialchars($batchInfo['batch_name']) ?></p>
<p><strong>Category:</strong> <?= htmlspecialchars($batchInfo['category_name']) ?></p>
<p><strong>Specialty:</strong> <?= htmlspecialchars($batchInfo['specialty_name']) ?></p>

<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if(!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>

<?php if($students->num_rows > 0): ?>
<form method="post" action="generate_attest.php" target="_blank" onsubmit="return validateSelection()">
    <table border="1" cellpadding="5" class="batchstud">
        <tr>
            <th><input type="checkbox" id="selectAll" onclick="toggleAll(this)"> Select All</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Matricule</th>
            <th>Action</th>
        </tr>
        <?php while($row = $students->fetch_assoc()): ?>
            <tr>
                <td><input type="checkbox" name="student_ids[]" value="<?= $row['id'] ?>"></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['matricule']) ?></td>
                <td>
                    <a href="?batch_id=<?= $batch_id ?>&delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <input type="hidden" name="batch_id" value="<?= $batch_id ?>">
    <br>
    <button type="submit" name="generate"  class="generate">Issue Attestation</button>
</form>

<script>
function toggleAll(master) {
    const checkboxes = document.querySelectorAll('input[name="student_ids[]"]');
    checkboxes.forEach(cb => cb.checked = master.checked);
}
function validateSelection() {
    const checked = document.querySelectorAll('input[name="student_ids[]"]:checked');
    if (checked.length === 0) {
        alert("Please select at least one student!");
        return false;
    }
    return true;
}
</script>

<?php else: ?>
<p>No students in this batch.</p>
<?php endif; ?>

<br>
<a href="batch.php" class="back">Back to Batches</a>

 <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>
