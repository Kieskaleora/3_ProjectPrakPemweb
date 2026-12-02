<?php
session_start();
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/upload.helper.php';

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

$aksi   = $_POST['aksi'] ?? 'tambah';
$userId = $_SESSION['id'];

// HAPUS POSTINGAN (hanya pemilik post atau admin)
if ($aksi === 'hapus') {
    $postId = (int) ($_POST['post_id'] ?? 0);

    $stmt = $connect->prepare("SELECT user_id, foto FROM posts WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $post = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$post || ($post['user_id'] != $userId && $_SESSION['role'] !== 'admin')) {
        header("location: ../user/community.php?pesan=tidakberhak");
        exit;
    }

    // Komentar ikut terhapus otomatis (FOREIGN KEY ... ON DELETE CASCADE)
    $stmt = $connect->prepare("DELETE FROM posts WHERE post_id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $stmt->close();

    hapusGambar($post['foto']);

    header("location: ../user/community.php?pesan=hapusberhasil");
    exit;
}

// TAMBAH POSTINGAN
$judul = trim($_POST['judul'] ?? '');
$isi   = trim($_POST['isi'] ?? '');

if ($judul === '' || $isi === '') {
    header("location: ../user/community.php?pesan=kosong");
    exit;
}

$foto = uploadGambar($_FILES['foto'] ?? null);

if ($foto === false) {
    header("location: ../user/community.php?pesan=gambar");
    exit;
}

// Simpan NULL jika tidak ada foto
$foto = ($foto === '') ? null : $foto;

$stmt = $connect->prepare("INSERT INTO posts (user_id, judul, isi, foto) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $userId, $judul, $isi, $foto);
$stmt->execute();
$stmt->close();

header("location: ../user/community.php?pesan=postberhasil");
exit;
?>
