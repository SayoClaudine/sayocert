<?php
session_start();
require_once __DIR__ . "/../config/db.php";

// 1. Security Check: Ensure user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// 2. Fetch Admin Data
$stmt = $conn->prepare("SELECT fullname, email FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

// 3. Handle File Upload
$photoDir = __DIR__ . "/../assets/images/admins/";
$photoFile = $photoDir . $userId . ".png";

if (isset($_POST['upload_photo']) && isset($_FILES['photo'])) {
    if (!is_dir($photoDir)) mkdir($photoDir, 0755, true);

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (in_array($_FILES['photo']['type'], $allowedTypes)) {
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $photoFile)) {
            // Success: Refresh to see changes
            header("Location: profile.php?success=1");
            exit;
        } else {
            $error = "Upload failed. Check folder permissions.";
        }
    } else {
        $error = "Invalid format. Use JPG, PNG, or GIF.";
    }
}

// Using a relative web path instead of a full server path
if (file_exists($photoFile)) {
    $photoPath = "../assets/images/admins/{$userId}.png?t=" . time();
} else {
    $photoPath = "../assets/images/default_admin.png";
}
?>

<?php include __DIR__ . "/../includes/header.php"; ?>

<style>
    .profile-card {
        padding: 40px 20px;
        max-width: 450px;
        margin: 100px auto;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        text-align: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .photo-container {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto 20px;
    }
    .profile-img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #f0f0f0;
        transition: border-color 0.3s;
    }
    .upload-label {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #070646;
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 2px solid white;
        font-size: 20px;
        transition: transform 0.2s;
    }
    .upload-label:hover {
        transform: scale(1.1);
        background: #13077c;
    }
    .admin-name {
        font-size: 24px;
        font-weight: bold;
        color: #070646;
        margin: 10px 0 5px;
    }
    .admin-email {
        color: #666;
        font-size: 16px;
        margin-bottom: 20px;
    }
    .role-badge {
        display: inline-block;
        background: rgb(94, 2, 117);
        color: #070646;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .btn-back {
        display: inline-block;
        margin-top: 30px;
        text-decoration: none;
        color: #070646;
        font-size: 14px;
        font-weight: 500;
    }
    .btn-back:hover { text-decoration: underline; }
</style>

<div class="profile-card">
    <div class="photo-container">
        <img src="<?= $photoPath ?>" alt="Admin Photo" class="profile-img">
        
        <form method="post" enctype="multipart/form-data" id="photoForm">
            <label for="photo" class="upload-label" title="Change Photo">+</label>
            <input type="file" name="photo" id="photo" style="display: none;" accept="image/*" onchange="document.getElementById('photoForm').submit()">
            <input type="hidden" name="upload_photo" value="1">
        </form>
    </div>

    <span class="role-badge">Administrator</span>
    <h2 class="admin-name"><?= htmlspecialchars($admin['fullname']) ?></h2>
    <p class="admin-email"><?= htmlspecialchars($admin['email']) ?></p>

    <?php if (isset($error)): ?>
        <p style="color: #d9534f; background: #f9ebeb; padding: 10px; border-radius: 5px; font-size: 14px;"><?= $error ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <p style="color: #5cb85c; font-size: 14px;"></p>
    <?php endif; ?>

    <a href="../admin/dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>