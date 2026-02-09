<?php
require_once __DIR__ . "/../config/db.php";

$catResult = $conn->query("SELECT * FROM categories ORDER BY id ASC");

$specResult = $conn->query("SELECT specialties.*, categories.name AS category_name FROM specialties JOIN categories ON specialties.category_id = categories.id ORDER BY specialties.id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories & Specialties</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>
    <h1>Categories and Specialties</h1>

    <h2>Categories</h2>

    <table border="1" cellpadding="8" class="cat">

        <tr>
            <th>ID</th>
            <th>Category Name</th>
        </tr>

        <?php while ($cat = $catResult->fetch_assoc()) { ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= $cat['name'] ?></td>
            </tr>
        <?php } ?>
    </table>

    <br><br>

    <h2>Specialties</h2>

    <table border="1" cellpadding="8" class="cat">
        <tr>
            <th>ID</th>
            <th>Specialty Name</th>
            <th>Category</th>
        </tr>

        <?php while ($spec = $specResult->fetch_assoc()) { ?>
            <tr>
                <td><?= $spec['id'] ?></td>
                <td><?= $spec['name'] ?></td>
                <td><?= $spec['category_name'] ?></td>
            </tr>
        <?php } ?>
    </table>

     <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>
