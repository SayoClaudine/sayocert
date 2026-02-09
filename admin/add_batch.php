<?php
require_once __DIR__ . "/../config/db.php";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $batchName     = trim($_POST['batch_name']);
    $categoryName  = trim($_POST['category_name']);
    $specialtyName = trim($_POST['specialty_name']);

    if (empty($batchName) || empty($categoryName) || empty($specialtyName)) {
        $error = "All fields are required";
    } else {
        $stmt = $conn->prepare("SELECT id FROM categories WHERE name=?");
        $stmt->bind_param("s", $categoryName);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $category_id = $result->fetch_assoc()['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->bind_param("s", $categoryName);
            $stmt->execute();
            $category_id = $stmt->insert_id;
        }

        $stmt = $conn->prepare("SELECT id FROM specialties WHERE name=? AND category_id=?");
        $stmt->bind_param("si", $specialtyName, $category_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $specialty_id = $result->fetch_assoc()['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO specialties (name, category_id) VALUES (?, ?)");
            $stmt->bind_param("si", $specialtyName, $category_id);
            $stmt->execute();
            $specialty_id = $stmt->insert_id;
        }

        //check if batch exist
        $checkStmt = $conn->prepare("SELECT id FROM batches WHERE name=? AND category_id=? AND specialty_id=?");
        $checkStmt->bind_param("sii", $batchName, $category_id, $specialty_id);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $error = "Batch for this category and specialty already exists.";
        } else {
            $insertStmt = $conn->prepare("INSERT INTO batches (name, category_id, specialty_id) VALUES (?, ?, ?)");
            $insertStmt->bind_param("sii", $batchName, $category_id, $specialty_id);
            if ($insertStmt->execute()) {
                $success = "Batch added successfully!";
            } else {
                $error = "Failed to add batch!";
            }
        }

        $checkStmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Batch</title>
       <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

   <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>

    <h2>Add New Batch</h2>

    <!-- display error if it didn't go successfully else print success message -->

    <?php if (!empty($error)) echo "<p id='msg' style='color:red;'>$error</p>"; ?>
    <?php if (!empty($success)) echo "<p id='msg' style='color:green;'>$success</p>"; ?>

    <form method="POST">
        <input type="text" name="batch_name" placeholder="Batch Name" required><br><br>
        <input type="text" name="category_name" placeholder="Category Name" required><br><br>
        <input type="text" name="specialty_name" placeholder="Specialty Name" required><br><br>
        <button type="submit" class="generate">Add Batch</button>
    </form>

    <a href="batch.php" class="back">Back to Table</a>

    <script>
        setTimeout(() => {
            const msg = document.getElementById('msg');
            if(msg) msg.style.display = 'none';
        }, 1000); // 1 second
    </script>

 <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>

