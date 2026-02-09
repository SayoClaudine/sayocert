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
    <title>Certificate Templates</title>
</head>
<body>

    <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>

<div class="mainContent">
    <h1>Certificate Templates</h1>
    <div class="templates-container">

        <?php while($t = $templates->fetch_assoc()): ?>
        <div class="template-card">

            <h3><?= htmlspecialchars($t['name']) ?></h3>

            <div class="certificate-preview">
                <?= renderTemplate($t['content'], $student) ?>
            </div>

            <div class="actions">
                <a class="edit" href="?edit=<?= $t['id'] ?><?= isset($_GET['student_id']) ? '&student_id='.$_GET['student_id'] : '' ?>">Edit</a>
                <a class="delete" href="?delete=<?= $t['id'] ?><?= isset($_GET['student_id']) ? '&student_id='.$_GET['student_id'] : '' ?>" onclick="return confirm('Delete template?')">Delete</a>
                <a class="select" href="generate_attest.php?template_id=<?= $t['id'] ?><?= isset($_GET['student_id']) ? '&student_id='.$_GET['student_id'] : '' ?>">Select</a>
            </div>

            <?php if(isset($_GET['edit']) && $_GET['edit']==$t['id']): ?>
            <form method="post">
                <input type="hidden" name="template_id" value="<?= $t['id'] ?>">
                <input type="text" name="name" value="<?= htmlspecialchars($t['name']) ?>" required>
                <textarea name="content"><?= htmlspecialchars($t['content']) ?></textarea>
                <button name="update_template">Save Changes</button>
            </form>
            <?php endif; ?>

        </div>
        <?php endwhile; ?>

        
    </div>
    <a href="add_template.php">Add more templates</a>
</div>
    <?php
        include __DIR__ . "/../includes/footer.php";
    ?>

</body>
</html>
