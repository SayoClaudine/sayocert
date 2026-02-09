
<?php
require_once "../config/db.php";

// Fetch all users from the users table in the database
$result = $conn->query("SELECT * FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Users List</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php
        include __DIR__ . "/../includes/sidebar.php";
    ?>
    <h2>Users List</h2>
    <table class="users">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
        <?php while($user = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['fullname']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <?php
        include __DIR__ . "/../includes/footer.php";
    ?>
</body>
</html>

