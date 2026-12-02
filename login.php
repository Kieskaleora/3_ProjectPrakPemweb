<?php
session_start();

// Jika sudah login, langsung arahkan sesuai role
if (isset($_SESSION['usn'])) {
    if ($_SESSION['role'] === 'admin') {
        header("location: admin/dashboard.php");
    } else {
        header("location: user/homepage.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="img/logo.jpg">
    <title>Login Page</title>
</head>
<body class="auth-page">
    <div class="loginContainer">
        <img src="img/logo.jpg" class="auth-logo" alt="Logo PetShop">
        <h2>Welcome</h2>
        <p class="subtitle">Please login to your account</p>

        <?php
        if (isset($_GET['pesan'])) {
            $pass = $_GET['pesan'];
            if ($pass == 'gagal') {
                echo '<div class="alert alert-danger">Username or password is incorrect.</div>';
            } elseif ($pass == 'logout') {
                echo '<div class="alert alert-info">You have been successfully logged out.</div>';
            } elseif ($pass == 'regisberhasil') {
                echo '<div class="alert alert-success">Registration successful, please login.</div>';
            } elseif ($pass == 'belumlogin') {
                echo '<div class="alert alert-danger">Silakan login terlebih dahulu.</div>';
            }
        }
        ?>

        <form action="logic/loginController.php" method="POST" id="formLogin">
            <div class="js-error"></div>

            <div class="input-group">
                <label for="usn">Username</label>
                <input type="text" name="usn" id="usn" placeholder="Enter Username"
                    value="<?= htmlspecialchars($_COOKIE['remember_usn'] ?? '', ENT_QUOTES) ?>" required>
            </div>

            <div class="input-group">
                <label for="pass">Password</label>
                <input type="password" name="pass" id="pass" placeholder="Enter Password" required>
            </div>

            <div class="remember-group">
                <input type="checkbox" name="remember" id="remember" value="yes"
                    <?= isset($_COOKIE['remember_usn']) ? 'checked' : '' ?>>
                <label for="remember">Remember me</label>
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="register-link">Belum punya akun? <a href="register.php">Registrasi</a></p>
    </div>

    <script src="script.js"></script>
</body>
</html>
