<?php
session_start();

// Jika sudah login, tidak perlu registrasi lagi
if (isset($_SESSION['usn'])) {
    header("location: index.php");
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
    <title>Registrasi</title>
</head>
<body class="auth-page">
    <div class="loginContainer">
        <img src="img/logo.jpg" class="auth-logo" alt="Logo PetShop">
        <h2>Registrasi User</h2>
        <p class="subtitle">Buat akun baru untuk belanja & berdiskusi</p>

        <?php
        if (isset($_GET['pesan'])) {
            $p = $_GET['pesan'];
            if ($p == 'kosong')      echo '<div class="alert alert-danger">Semua kolom wajib diisi</div>';
            if ($p == 'bedapass')    echo '<div class="alert alert-danger">Konfirmasi password berbeda</div>';
            if ($p == 'pendek')      echo '<div class="alert alert-danger">Password minimal 6 karakter</div>';
            if ($p == 'usernameada') echo '<div class="alert alert-danger">Username sudah dipakai</div>';
            if ($p == 'email')       echo '<div class="alert alert-danger">Format email tidak valid</div>';
            if ($p == 'gagal')       echo '<div class="alert alert-danger">Registrasi Gagal, Coba Lagi</div>';
        }
        ?>

        <form action="logic/registerController.php" method="POST" id="formRegister">
            <div class="js-error"></div>

            <div class="input-group">
                <label for="nama">Nama Lengkap :</label>
                <input type="text" name="nama" id="nama" placeholder="Masukkan Nama Lengkap" required>
            </div>

            <div class="input-group">
                <label for="usn">Username :</label>
                <input type="text" name="usn" id="usn" placeholder="Masukkan Username" required>
            </div>

            <div class="input-group">
                <label for="email">Email :</label>
                <input type="email" name="email" id="email" placeholder="Masukkan Email" required>
            </div>

            <div class="input-group">
                <label for="alamat">Alamat :</label>
                <textarea name="alamat" id="alamat" placeholder="Masukkan Alamat" required></textarea>
            </div>

            <div class="input-group">
                <label for="pass">Password :</label>
                <input type="password" name="pass" id="pass" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="input-group">
                <label for="confirm">Konfirmasi Password :</label>
                <input type="password" name="confirm" id="confirm" placeholder="Ulangi Password" required>
            </div>

            <button type="submit">Daftar</button>
        </form>

        <p class="register-link">Sudah Punya Akun? <a href="login.php">Login</a></p>
    </div>

    <script src="script.js"></script>
</body>
</html>
