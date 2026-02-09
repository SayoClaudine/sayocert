<?php
// ===== DATABASE CONNECTION =====
$conn = new mysqli("localhost", "root", "", "school_db");
if ($conn->connect_error) {
    die("Connection failed");
}

// ===== GET STUDENT ID =====
$id = $_GET['id'] ?? 1;

// ===== UPLOAD PROFILE PICTURE =====
if (isset($_POST['upload'])) {
    $folder = "uploads/";
    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $fileName = time() . "_" . $_FILES['profile_pic']['name'];
    $path = $folder . $fileName;

    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $path)) {
        $conn->query("UPDATE students SET profile_pic='$path' WHERE id='$id'");
        header("Location: student_profile.php?id=$id");
        exit();
    }
}

// ===== FETCH STUDENT =====
$result = $conn->query("SELECT * FROM students WHERE id='$id'");
$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
</head>
<body>

<h2>Student Profile</h2>

<img src="<?= $student['profile_pic'] ?: 'uploads/default.png' ?>"
     width="150" height="150" style="border-radius:50%;">

<p><strong>Full Name:</strong> <?= $student['fullname'] ?></p>
<p><strong>Matricule:</strong> <?= $student['matricule'] ?></p>
<p><strong>Email:</strong> <?= $student['email'] ?></p>
<p><strong>Department:</strong> <?= $student['department'] ?></p>

<hr>

<h3>Upload Profile Picture</h3>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="profile_pic" required>
    <br><br>
    <button type="submit" name="upload">Upload</button>
</form>

</body>
</html>
