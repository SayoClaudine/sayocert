<?php
require_once __DIR__ . "/../config/db.php";
session_start();

if(isset($_POST['add_template'])){

    $name = $_POST['name'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("INSERT INTO templates (name, content, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $name, $content);
    $stmt->execute();

    header("Location: templates.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Template</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<?php include __DIR__ . "/../includes/sidebar.php"; ?>

<div class="main">

<h2>Add New Template</h2>

<form method="POST">

<label>Template Name</label><br>
<input type="text" name="name" placeholder="Enter template name" required style="width:100%; padding:10px;"><br><br>

<label>Template Content</label><br>
<textarea name="content" rows="10" placeholder="Enter template HTML or text..." style="width:100%; padding:10px;" required></textarea><br><br>

<button type="submit" name="add_template" class="action-btn1">
Add Template
</button>

</form>

</div>

</body>
</html>