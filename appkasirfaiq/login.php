<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $cek = $koneksi->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");
    if ($cek->num_rows > 0) {
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login Kasir</title>
    <link rel="stylesheet" href="assets/login.css">
</head>
<body>

<div class="login-container">
    <div class="login-box">
        <h2>Aplikasi Kasir</h2>
        <p class="subtitle">Silakan masuk ke akun Anda</p>

        <?php if (!empty($error)) echo "<div class='alert'>$error</div>"; ?>

        <form method="POST">
            <input type="text" name="username" class="input" placeholder="Username" required>
            <input type="password" name="password" class="input" placeholder="Password" required>
            <button type="submit" name="login" class="btn-login">Login</button>
        </form>

        <div class="footer">
            © <?= date("Y"); ?> Aplikasi Kasir Modern
        </div>
    </div>
</div>

</body>
</html>
