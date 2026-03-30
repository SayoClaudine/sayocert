<?php
require_once __DIR__ . "/../config/db.php";

$result = mysqli_query($conn, "SELECT * FROM template");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Template</title>
    <link rel="stylesheet" href="../assets/css/templates.css">
</head>

<body>
    <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>
    <h2>Select a Certificate Template</h2>

    <form method="POST" action="generate_attest.php">

        <div class="container">

            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <h4><?php echo $row['name']; ?></h4>

                    <iframe src="<?php echo '../' . $row['file_path']; ?>#zoom=FitH"></iframe>

                    <br><br>
                    <input type="radio" name="template_id" value="<?php echo $row['id']; ?>" required>
                </div>
            <?php endwhile; ?>
        </div>

        <button type="submit" class="btn" name="issue" id="issue">Generate Certificate</button>

    </form>
    <?php
        include __DIR__ . "/../includes/footer.php";
    ?>

</body>
</html>