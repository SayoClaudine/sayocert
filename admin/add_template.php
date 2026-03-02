<?php
require_once __DIR__ . "/../config/db.php";
session_start();

if (isset($_POST['add_template'])) {
    $name = $_POST['name'];
    $content = "
    <div style='border:10px solid #1a2a6c; padding:20px; text-align:center; background:white; font-family:Arial;'>
        <img class='tpl-logo' src='../assets/img/default-logo.png' style='width:60px; margin-bottom:10px;'>
        <h2 style='color:#1a2a6c; margin:0;'>INTERNSHIP ATTESTATION</h2>
        <p>This is to certify that</p>
        <h1 style='color:#333;'>{{student_name}}</h1>
        <p>Has completed their program for a period of {{period}}</p>
        <div style='display:flex; justify-content:space-between; margin-top:40px;'>
            <div style='width:80px; height:80px; border:1px solid #ddd;'>[QR CODE]</div>
            <div style='border-top:1px solid #000; width:140px; margin-top:40px;'>Signature</div>
        </div>
    </div>";
    
    $stmt = $conn->prepare("INSERT INTO templates (name, content, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $name, $content);
    $stmt->execute();
    $new_id = $conn->insert_id;
    // Jump straight to the editor for the new template
    header("Location: templates.php?edit_id=" . $new_id);
    exit;
}

$recent = $conn->query("SELECT * FROM templates ORDER BY created_at DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Template</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include __DIR__ . "/../includes/sidebar.php"; ?>
    <div class="main">
        <h1>Create New Template</h1>
        <form method="post" style="background:#f4f4f4; padding:20px; border-radius:8px; border:1px solid #ddd;">
            <label>Template Name</label><br>
            <input type="text" name="name" placeholder="e.g. Batch A Certificate" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ccc;">
            <button name="add_template" class="action-btn1">Create & Open Graphic Editor</button>
        </form>

        <h2 style="margin-top:40px;">Recently Added Designs</h2>
        <div style="display:flex; gap:15px;">
            <?php while($t = $recent->fetch_assoc()): ?>
                <div style="padding:15px; border:1px solid #1a2a6c; width:220px; background:#fff; border-radius:5px; box-shadow: 2px 2px 10px rgba(0,0,0,0.05);">
                    <strong style="display:block; margin-bottom:5px;"><?= htmlspecialchars($t['name']) ?></strong>
                    <a href="templates.php?edit_id=<?= $t['id'] ?>" style="color:#f2a900; font-size:13px; text-decoration:none; font-weight:bold;">→ Open in Graphic Editor</a>
                </div>
            <?php endwhile; ?>
        </div>
        <br>
        <a href="templates.php" class="action-btn1" style="background:#666;">View All Templates</a>
    </div>
</body>
</html>