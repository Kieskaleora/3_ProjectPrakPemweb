<?php
session_start();
require_once __DIR__ . '/../config/connection.php';

$usn  = trim($_POST['usn'] ?? '');
$pass = $_POST['pass'] ?? '';

if ($usn === '' || $pass === '') {
    header("location: ../login.php?pesan=gagal");
    exit;
}

$stmt = $connect->prepare("SELECT user_id, nama, username, password, role, foto_profil FROM users WHERE username = ?");
$stmt->bind_param("s", $usn);
$stmt->execute();
$result = $stmt->get_result();
$data   = $result->fetch_assoc();
$stmt->close();

if ($data && password_verify($pass, $data['password'])) {
    session_regenerate_id(true);
    $_SESSION['usn']  = $data['username'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];
    $_SESSION['id']   = $data['user_id'];
    $_SESSION['foto'] = $data['foto_profil'];

    if (isset($_POST['remember'])) {
        setcookie('remember_usn', $usn, time() + (86400 * 8), '/');
    } else {
        setcookie('remember_usn', '', time() - 3600, '/');
    }

    if ($data['role'] === 'admin') {
        header("location: ../admin/dashboard.php");
    } else {
        header("location: ../user/homepage.php");
    }
    exit;
} else {
    header("location: ../login.php?pesan=gagal");
    exit;
}
?>
