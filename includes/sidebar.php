<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/sidebar.css">
</head>
<body>

<header>
    <div class="logo">
        <img src="../assets/images/logo.png" alt="logo">
        <div>
            <span>SAYO<span style="color: #5f320d;">CERT</span></span><br>
            <span>Attested Approved Archived</span>
        </div>
    </div>
    <nav>
        <a href="dashboard.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">▲</div>

<div class="sidebar" id="sidebar">
    <h2>MENU</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="studtable.php">Students</a></li>
        <li><a href="users.php">Users</a></li>
        <li><a href="batch.php">Batches</a></li>
        <li><a href="catspec.php">Categories & Specialties</a></li>
        <li><a href="attest_view.php">Attestations Issued</a></li>
        <li><a href="templates.php">Templates</a></li>
        <li><a href="act_logs.php">Activity Logs</a></li>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div id="mainContent" class="main-content">
    <div class="content-wrapper">
        <?php
        if(isset($pageContent)) {
            echo $pageContent;
        }
        ?>
    </div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const main = document.getElementById("mainContent");

    sidebar.classList.toggle("hidden");

    if(sidebar.classList.contains("hidden")) {
        main.classList.remove("shifted");
    } else {
        main.classList.add("shifted");
    }
}

// Set initial margin on page load
window.addEventListener("load", () => {
    const sidebar = document.getElementById("sidebar");
    const main = document.getElementById("mainContent");

    if(!sidebar.classList.contains("hidden")) {
        main.classList.add("shifted");
    }
});
</script>
</body>
</html>
