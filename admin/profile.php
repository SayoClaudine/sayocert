<?php
session_start();
require_once __DIR__ . "/../config/db.php";

// Fetch admin info from users table
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT fullname, email FROM users WHERE id = ? AND role = 'admin'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if (!$admin) {
    header("Location: login.php");
    exit;
}

$photoDir = __DIR__ . "/../assets/images/admins/";
$photoFile = $photoDir . $userId . ".png";

//upload photo
if (isset($_POST['upload_photo']) && isset($_FILES['photo'])) {
    if (!is_dir($photoDir)) mkdir($photoDir, 0755, true);

    $tempFile = $_FILES['photo']['tmp_name'];
    $targetFile = $photoFile;

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (in_array($_FILES['photo']['type'], $allowedTypes)) {
        if (file_exists($targetFile)) unlink($targetFile);

        if (move_uploaded_file($tempFile, $targetFile)) {
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $error = "Failed to upload image. Check folder permissions.";
        }
    } else {
        $error = "Only JPG, PNG, GIF files allowed.";
    }
}

if (file_exists($photoFile)) {
    $photoPath = "/assets/images/admins/{$userId}.png?ver=" . filemtime($photoFile);
} else {
    $photoPath = "/assets/images/default_admin.png";
}
?>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div style="padding: 20px; max-width: 600px; margin: 120px auto 0; background-color: #f4f4f4; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
    <h2 style="text-align: center; color: #070646;">Admin Profile</h2>
    
    <div style="display: flex; flex-direction: column; align-items: center; gap: 15px; margin-top: 20px;">
        
        <form method="post" enctype="multipart/form-data" style="position: relative; width: 140px; height: 140px; border-radius: 50%; overflow: hidden; border: 2px solid #13077c;">
            <img src="<?= $photoPath ?>" alt="Admin Photo" style="width: 100%; height: 100%; object-fit: cover; display: block;">
            
            <label for="photo" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: rgba(12,6,90,0.8); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-weight: bold; font-size: 24px; border: 2px solid white; transition: background-color 0.3s;">+</label>

            <input type="file" name="photo" id="photo" style="display: none;" accept="image/*" onchange="this.form.submit()">
            <input type="hidden" name="upload_photo" value="1">
        </form>

        <?php 
            echo '<p style="text-align: center; font-size: 18px; line-height: 1.4; margin: 0;">
                <span style="display: block; font-weight:bold; color:#10085a;">' . htmlspecialchars($admin['fullname']) . '</span>
                <span style="display: block; font-weight: normal; color:#160869;">' . htmlspecialchars($admin['email']) . '</span>
              </p>'; 
        ?>

        <?php if (isset($error)) { ?>
            <p style="color:red; text-align:center;"><?= $error ?></p>
        <?php } ?>
    </div>
</div>
    <?php
        include __DIR__ . "/../includes/footer.php";
    ?>

