<?php
require_once __DIR__ . "/../config/db.php";

if (isset($_POST['update_student'])) {
    $stmt = $conn->prepare("UPDATE students SET fullname=?, email=?, matricule=?, institution=?, startdate=?, enddate=?, gender=? WHERE id=?");

    $stmt->bind_param("ssssssssi", $_POST['fullname'], $_POST['email'], $_POST['matricule'], $_POST['institution'], $_POST['startdate'], $_POST['enddate'], $_POST['gender'], $_POST['id']);
    $stmt->execute();
}

$sql = "SELECT id, fullname, email, matricule, institution, startdate, enddate, gender FROM students";
$result = $conn->query($sql);

$edit_id = $_GET['edit'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management - Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>



    <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>
    <h1>Student Management</h1>
<table border="1" cellpadding="5" cellspacing="0" class="students">
<tr>
    <th>Full Name</th>
    <th>Email</th>
    <th>Matricule</th>
    <th>Institution</th>
    <th>Start Date</th>
    <th>End Date</th>
    <th>Gender</th>
    <th class="action">Actions</th>
</tr>

<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        if ($edit_id == $row['id']) {
            echo "<form method='post'><tr>
                <td><input name='fullname' value='{$row['fullname']}'></td>
                <td><input name='email' value='{$row['email']}'></td>
                <td><input name='matricule' value='{$row['matricule']}'></td>
                <td><input name='institution' value='{$row['institution']}'></td>
                <td><input type='date' name='startdate' value='{$row['startdate']}'></td>
                <td><input type='date' name='enddate' value='{$row['enddate']}'></td>
                <td><input name='gender' value='{$row['gender']}'></td>
                <td>
                    <input type='hidden' name='id' value='{$row['id']}'>
                    <button name='update_student'>Save</button> 
                    <a href='studtable.php'>Cancel</a>
                </td>
            </tr></form>";
        } else {
            echo "<tr>
                <td>{$row['fullname']}</td>
                <td>{$row['email']}</td>
                <td>{$row['matricule']}</td>
                <td>{$row['institution']}</td>
                <td>{$row['startdate']}</td>
                <td>{$row['enddate']}</td>
                <td>{$row['gender']}</td>
                <td>
                    <a class='action-btn1' href='?edit={$row['id']}'>Edit</a>
                    <a class='action-btn2' href='delete_student.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a><br><br>
                    <a class='action-btn3' href='generate_attest.php?student_id={$row['id']}'>Generate Attestation</a>
                </td>
            </tr>";
        }
    }
} else {
    echo "<tr><td colspan='9' style='text-align:center;'>No students found</td></tr>";
}
?>
</table>
    <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>
