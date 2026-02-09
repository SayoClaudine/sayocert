<?php
include __DIR__ . "/../includes/sidebar.php";
?>

<header style="background-color: #07032b; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; position: fixed; top: 0; left: 0; width: 100%; z-index: 1500;">
    <div class="logo" style="display: flex; align-items: center; gap: 10px;">
        <img src="../assets/images/logo.png" alt="logo" style="width:80px; height:80px; object-fit:contain;">
        <div style="line-height: 1.2;">
            <span style="font-weight: bold; font-size: 18px;">SAYO<span style="color: #5f320d;">CERT</span></span><br>
            <span style="font-size: 12px;">Attested Approved Archived</span>
        </div>
    </div>
    <nav>
        <a href="dashboard.php" style="color: white; margin-right: 20px; text-decoration: none;">Home</a>
        <a href="profile.php" style="color: white; margin-right: 20px; text-decoration: none;">Profile</a>
        <a href="logout.php" style="color: white; text-decoration: none;">Logout</a>
    </nav>
</header>



