<?php
session_start();
require 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
    } else {
        echo "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" href="style_login.css">
</head>

<body>

    <div class="login-container">
        <h2>Login</h2>
        <form method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Login</button>
        </form>
        <a href="register.php">Belum punya akun? Register</a>
        <?php if (isset($_SESSION['user'])): ?>
            <p>Halo, <?= $_SESSION['user']['username'] ?>! <a href="logout.php">Logout</a></p>
        <?php endif; ?>
    </div>

</body>

</html>