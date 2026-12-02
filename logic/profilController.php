<?php
session_start();
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/upload.helper.php';

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

$aksi   = $_POST['aksi'] ?? '';
$userId = $_SESSION['id'];

// =====================================================
// GANTI PASSWORD
// =====================================================
if ($aksi === 'password') {
    $passLama = $_POST['pass_lama'] ?? '';
    $passBaru = $_POST['pass_baru'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($passLama === '' || $passBaru === '') {
        header("location: ../user/profile.php?pesan=passkosong");
        exit;
    }

    if (strlen($passBaru) < 6) {
        header("location: ../user/profile.php?pesan=pendek");
        exit;
    }

    if ($passBaru !== $confirm) {
        header("location: ../user/profile.php?pesan=bedapass");
        exit;
    }

    $stmt = $connect->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$data || !password_verify($passLama, $data['password'])) {
        header("location: ../user/profile.php?pesan=passsalah");
        exit;
    }

    $hash = password_hash($passBaru, PASSWORD_DEFAULT);

    $stmt = $connect->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $stmt->bind_param("si", $hash, $userId);
    $stmt->execute();
    $stmt->close();

    header("location: ../user/profile.php?pesan=passberhasil");
    exit;
}

// =====================================================
// EDIT PROFIL (data diri, bio, foto profil)
// =====================================================
if ($aksi !== 'edit') {
    header("location: ../user/profile.php");
    exit;
}

$nama   = trim($_POST['nama'] ?? '');
$email  = trim($_POST['email'] ?? '');
$noHp   = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$bio    = trim($_POST['bio'] ?? '');

if ($nama === '' || $email === '' || $alamat === '') {
    header("location: ../user/profile.php?pesan=kosong");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("location: ../user/profile.php?pesan=email");
    exit;
}

// No HP opsional, jika diisi hanya boleh angka (boleh diawali +), 8-15 digit
if ($noHp !== '' && !preg_match('/^\+?[0-9]{8,15}$/', $noHp)) {
    header("location: ../user/profile.php?pesan=nohp");
    exit;
}

if (strlen($bio) > 300) {
    header("location: ../user/profile.php?pesan=bio");
    exit;
}

$fotoBaru = uploadGambar($_FILES['foto_profil'] ?? null);

if ($fotoBaru === false) {
    header("location: ../user/profile.php?pesan=gambar");
    exit;
}

// Ambil foto lama untuk dipakai lagi / dihapus jika diganti
$stmt = $connect->prepare("SELECT foto_profil FROM users WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$lama = $stmt->get_result()->fetch_assoc();
$stmt->close();

$foto = ($fotoBaru === '') ? $lama['foto_profil'] : $fotoBaru;

// Simpan NULL jika kolom opsional dikosongkan
$noHp = ($noHp === '') ? null : $noHp;
$bio  = ($bio === '') ? null : $bio;

$stmt = $connect->prepare("UPDATE users SET nama = ?, email = ?, no_hp = ?, alamat = ?, bio = ?, foto_profil = ? WHERE user_id = ?");
$stmt->bind_param("ssssssi", $nama, $email, $noHp, $alamat, $bio, $foto, $userId);
$stmt->execute();
$stmt->close();

// Hapus file foto lama jika sudah diganti
if ($fotoBaru !== '') {
    hapusGambar($lama['foto_profil']);
}

// Perbarui session agar navbar langsung berubah
$_SESSION['nama'] = $nama;
$_SESSION['foto'] = $foto;

header("location: ../user/profile.php?pesan=editberhasil");
exit;
?>
