<?php
session_start();
require_once __DIR__ . '/../config/connection.php';

$usn     = trim($_POST['usn'] ?? '');
$nama    = trim($_POST['nama'] ?? '');
$email   = trim($_POST['email'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$pass    = $_POST['pass'] ?? '';
$confirm = $_POST['confirm'] ?? '';

if ($nama === '' || $usn === '' || $email === '' || $alamat === '' || $pass === '') {
    header("location: ../register.php?pesan=kosong");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("location: ../register.php?pesan=email");
    exit;
}

if (strlen($pass) < 6) {
    header("location: ../register.php?pesan=pendek");
    exit;
}

if ($pass !== $confirm) {
    header("location: ../register.php?pesan=bedapass");
    exit;
}

$stmt = $connect->prepare("SELECT user_id FROM users WHERE username = ?");
$stmt->bind_param("s", $usn);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    header("location: ../register.php?pesan=usernameada");
    exit;
}
$stmt->close();

$hash = password_hash($pass, PASSWORD_DEFAULT);
$role = 'user';

$stmt = $connect->prepare("INSERT INTO users (nama, username, password, email, alamat, role) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $nama, $usn, $hash, $email, $alamat, $role);

if ($stmt->execute()) {
    header("location: ../login.php?pesan=regisberhasil");
} else {
    header("location: ../register.php?pesan=gagal");
}
exit;
?>
