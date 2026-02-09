<?php
require_once __DIR__ . "/../config/db.php";

$student = null;
if (isset($_GET['student_id'])) {
    $sid = intval($_GET['student_id']);
    $s = $conn->prepare("
        SELECT s.fullname, s.institution, s.startdate, s.enddate, b.name AS batch
        FROM students s
        LEFT JOIN batches b ON s.batch_id = b.id
        WHERE s.id = ?
    ");
    $s->bind_param("i", $sid);
    $s->execute();
    $student = $s->get_result()->fetch_assoc();
}

$success = $error = "";
if (isset($_POST['add_template'])) {
    $name = trim($_POST['name']);
    $content = trim($_POST['content']);

    if ($name && $content) {
        $stmt = $conn->prepare("INSERT INTO templates (name, content, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $name, $content);
        if ($stmt->execute()) {
            $success = "Template added successfully!";
        } else {
            $error = "Failed to add template.";
        }
    } else {
        $error = "Both fields are required.";
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM templates WHERE id = $id");
    header("Location: templates.php" . (isset($_GET['student_id']) ? "?student_id=".$_GET['student_id'] : ""));
    exit;
}

if (isset($_POST['update_template'])) {
    $id = intval($_POST['template_id']);
    $name = $_POST['name'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE templates SET name=?, content=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $content, $id);
    $stmt->execute();
}

$templates = $conn->query("SELECT * FROM templates ORDER BY created_at DESC");

function renderTemplate($content, $student) {
    if (!$student) return $content;
    $replace = [
        '{{student_name}}' => $student['fullname'],
        '{{batch}}'        => $student['batch'],
        '{{start_date}}'   => $student['startdate'],
        '{{end_date}}'     => $student['enddate'],
        '{{issue_date}}'   => date("d M Y")
    ];
    return str_replace(array_keys($replace), array_values($replace), $content);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add & Manage Certificate Templates</title>
   <link rel="stylesheet" href="../assets/css/admin.css">
<script>

</head>
<body>
    <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>

<div class="main">
<h1>Add New Template</h1>

<?php if($success) echo "<p style='color:green'>$success</p>"; ?>
<?php if($error) echo "<p style='color:red'>$error</p>"; ?>

<form method="post">
<input type="text" name="name" placeholder="Template Name" required>
<textarea name="content" placeholder="Template HTML content with placeholders"></textarea>
<button name="add_template">Add Template</button>
</form>

<h2>Existing Templates</h2>
<div class="templates-container">
<?php while($t=$templates->fetch_assoc()): ?>
<div class="template-card">
<h3><?= htmlspecialchars($t['name']) ?></h3>
<div class="certificate-preview"><?= renderTemplate($t['content'],$student) ?></div>
<div class="actions">
    <a class="edit" href="?edit=<?= $t['id'] ?>">Edit</a>
    <a class="delete" href="?delete=<?= $t['id'] ?>" onclick="return confirm('Delete template?')">Delete</a>
    <a class="select" href="generate_attest.php?template_id=<?= $t['id'] ?>&student_id=<?= $_GET['student_id'] ?? '' ?>">Select</a>
</div>

<?php if(isset($_GET['edit']) && $_GET['edit']==$t['id']): ?>
<form method="post">
<input type="hidden" name="template_id" value="<?= $t['id'] ?>">
<input type="text" name="name" value="<?= htmlspecialchars($t['name']) ?>" required>
<textarea name="content"><?= htmlspecialchars($t['content']) ?></textarea>
<button name="update_template" class="generate">Save Changes</button>
</form>
<?php endif; ?>

</div>
<?php endwhile; ?>
</div>

</div>
function toggleSidebar(){
    var sb = document.querySelector('.sidebar');
    if(sb.style.width=='220px'){sb.style.width='0px';}else{sb.style.width='220px';}
}
</script>


    <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>
