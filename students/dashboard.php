<?php
session_start();
require_once __DIR__ . "/../config/db.php";

// Fetch student info
$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT fullname, email FROM users WHERE id = ? AND role = 'student'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard</title>
    <link rel="stylesheet" href="../assets/css/students.css">
</head>
<body>

<header>
    <div class="logo">Hello, <?= htmlspecialchars($student['fullname']) ?></div>
    <div id="hamburgerToggle" style="cursor:pointer;">
        <div class="hamburger"></div>
    </div>
</header>

<div id="sidebarMenu">
    <ul>
        <li><a href="dashboard.php">Home</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="settings.php">Settings</a></li>
        <li><a href="help.php">Help</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</div>

<div id="overlay"></div>

<div id="mainContent">

<h1>Student Dashboard</h1>

<div class="cards-grid">
    <div class="card">
        <a href="profile.php">View Profile</a>
        <p>Check and update your personal info.</p>
        <button class="action-btn profile-btn">Go</button>
    </div>
    <div class="card">
        <a href="portfolio.php">Upload Portfolio</a>
        <p>Submit your projects and work.</p>
        <button class="action-btn portfolio-btn">Go</button>
    </div>
    <div class="card">
        <a href="notifications.php">Notifications</a>
        <p>View latest announcements.</p>
        <button class="action-btn notification-btn">View</button>
    </div>
    <div class="card">
        <a href="#">Helpful Resources</a>
        <p>Access guides, FAQs, and tips.</p>
        <button class="action-btn profile-btn">Open</button>
    </div>
</div>

<div class="section">
    <h2>About Your Dashboard</h2>
    <p>This dashboard provides quick access to your profile, portfolio, and notifications. All actions are streamlined for students.</p>
</div>

<div class="section">
    <h2>Student Tips & Updates</h2>
    <ul>
        <li>Keep your portfolio updated.</li>
        <li>Check notifications daily.</li>
        <li>Contact support if you encounter issues.</li>
        <li>Explore all sections to get the most out of your account.</li>
    </ul>
</div>

</div>

<script>
const hamburgerToggle = document.getElementById('hamburgerToggle');
const sidebarMenu = document.getElementById('sidebarMenu');
const overlay = document.getElementById('overlay');

hamburgerToggle.addEventListener('click', () => {
    sidebarMenu.classList.toggle('active');
    overlay.classList.toggle('active');
});


overlay.addEventListener('click', () => {
    sidebarMenu.classList.remove('active');
    overlay.classList.remove('active');
});
</script>

 <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>
