

<?php
require_once __DIR__ . "/../config/db.php";

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM batches WHERE id=$id");
    echo "<script>window.location='batch.php';</script>";
    exit;
}


$sql = "SELECT batches.id, batches.name AS batch_name, categories.name AS category_name, specialties.name AS specialty_name FROM batches JOIN categories ON batches.category_id = categories.id JOIN specialties ON batches.specialty_id = specialties.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Batch Management</title>
 <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>

    <h2>Batch Management</h2>

    <table border="1" cellpadding="10" class="batchstud">
        <tr>
            <th>Batch Name</th>
            <th>Category</th>
            <th>Specialty</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><a href="batch_stud.php?batch_id=<?= $row['id'] ?>" class="batchy"><?= $row['batch_name'] ?></a></td>
                <td><?= $row['category_name'] ?></td>
                <td><?= $row['specialty_name'] ?></td>
                <td><a href="?delete=<?= $row['id'] ?>"onclick="return confirm('Are you sure you want to delete this batch?')" class="btn">Delete</a></td>
            </tr>
        <?php } ?>
    </table>

    <br><br>
    <a href="add_batch.php" class="back">Add New Batch</a>

     <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>
