<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$categories = $conn->query("SELECT * FROM categories");
$specialties = $conn->query("SELECT * FROM specialties");

if (isset($_POST['ajax']) && isset($_POST['category_id'])) {
    $catId = intval($_POST['category_id']);
    $stmt = $conn->prepare("SELECT id, name FROM specialties WHERE category_id=?");
    $stmt->bind_param("i", $catId);
    $stmt->execute();
    $result = $stmt->get_result();
    echo '<option value="">-- Select Specialty --</option>';
    while ($row = $result->fetch_assoc()) {
        echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST" && !isset($_POST['ajax'])) {

    $fullname    = $_POST["fullname"];
    $email       = $_POST["email"];
    $matricule   = $_POST["matricule"];
    $institution = $_POST["institution"];
    $startdate   = $_POST["startdate"];
    $enddate     = $_POST["enddate"];
    $gender      = $_POST["gender"];
    $portfolio   = $_POST["portfolio_link"] ?? null;
    $categoryId  = $_POST["category_id"];
    $specialtyId = $_POST["specialty_id"];
    $password    = $_POST["password"];
    $confirm     = $_POST["confirmPassword"];

    if (
        empty($fullname) || empty($email) || empty($matricule) ||
        empty($institution) || empty($startdate) || empty($enddate) ||
        empty($gender) || empty($categoryId) || empty($specialtyId) ||
        empty($password) || empty($confirm)
    ) {
        exit("All fields are required.");
    }

    if ($password !== $confirm) {
        exit("Passwords do not match.");
    }

    if ($enddate <= $startdate) {
        exit("End date must be after start date.");
    }

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        exit("Email already registered.");
    }
    $check->close();

    $conn->begin_transaction();

    try {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $userStmt = $conn->prepare(
            "INSERT INTO users (email, password, role) VALUES (?, ?, 'student')"
        );
        $userStmt->bind_param("ss", $email, $hashed);
        $userStmt->execute();
        $user_id = $conn->insert_id;
        $userStmt->close();

        $batch_stmt = $conn->prepare(
            "SELECT id FROM batches WHERE category_id=? AND specialty_id=?"
        );
        $batch_stmt->bind_param("ii", $categoryId, $specialtyId);
        $batch_stmt->execute();
        $batch_stmt->bind_result($batchId);
        $batch_stmt->fetch();
        $batch_stmt->close();

        if (!$batchId) {
            throw new Exception("Batch not found.");
        }

        $stmt = $conn->prepare(
            "INSERT INTO students
            (user_id, fullname, email, matricule, institution, startdate, enddate, gender, portfoliolink, category_id, specialty_id, batch_id)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?)"
        );

        $stmt->bind_param(
            "issssssssiii",
            $user_id,
            $fullname,
            $email,
            $matricule,
            $institution,
            $startdate,
            $enddate,
            $gender,
            $portfolio,
            $categoryId,
            $specialtyId,
            $batchId
        );

        $stmt->execute();
        $stmt->close();

        $conn->commit();
        echo "Registration successful";

    } catch (Exception $e) {
        $conn->rollback();
        echo $e->getMessage();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>
<link rel="stylesheet" href="./../assets/css/form.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container">

    <!-- LEFT CARD -->
    <form action="register.php" method="POST" class="form-card">
        
        <div class="logo">
            <img src="./../assets/images/logo.png" alt="Logo">
        </div>

        <h2>Student Registration Form</h2>

        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>

        <input type="text" name="matricule" placeholder="Matricule Number" required>
        <input type="text" name="institution" placeholder="Institution" required>

        <input type="date" name="startdate" required>
        <input type="date" name="enddate" required>

        <select name="gender" required>
            <option value="">--Select Gender--</option>
            <option value="female">Female</option>
            <option value="male">Male</option>
            <option value="other">Other</option>
        </select>

        <input type="text" name="portfolio_link" placeholder="Portfolio Link (Optional)" disabled>

        <select name="category_id" id="category" required>
            <option value="">-- Select Category --</option>
            <?php while ($cat = $categories->fetch_assoc()) { ?>
                <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
            <?php } ?>
        </select>

        <select name="specialty_id" id="specialty" required>
            <option value="">-- Select Specialty --</option>
        </select>

        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirmPassword" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
    </form>

    <!-- RIGHT BLANK CARD -->
    <div class="side-card"></div>

</div>

<script>
$(document).ready(function(){
    $('#category').change(function(){
        const catId = $(this).val();
        if(catId){
            $.post('register.php', {ajax:1, category_id:catId}, function(data){
                $('#specialty').html(data);
            });
        } else {
            $('#specialty').html('<option value="">-- Select Specialty --</option>');
        }
    });
});
</script>

</body>
</html>
