<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $user['fullname'];

            if ($_SESSION['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
                exit;
            }
            elseif ($_SESSION['role'] === 'student') {
                header("Location: ../students/dashboard.php");
                exit;
            }
            else {
                $error = "User role not recognized";
            }

        } else {
            $error = "Incorrect password";
        }

    } else {
        $error = "User does not exist";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link rel="stylesheet" href="./../assets/css/form.css">

</head>

<body>

        <div class="container">

            <form action="login.php" method="POST" class="form-card">

                <div class="logo">
                    <img src="./../assets/images/logo.png" alt="Logo">
                </div>

                <h2>Login Form</h2>

                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Login</button>

                <?php
                    if ($_SERVER['REQUEST_METHOD'] === "POST" && !empty($error)) {
                        echo "<p class='error' id='errorMsg'>$error</p>";
                }
            ?>

        </form>
    </div>

    <script>
        setTimeout(() => {
            const error = document.getElementById("errorMsg");
            if (error) error.style.display = "none";
        }, 2000);
    </script>

</body>
</html>