<?php
session_start();
require_once __DIR__ . '/../config/connection.php';

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

$aksi   = $_POST['aksi'] ?? 'tambah';
$userId = $_SESSION['id'];

// =====================================================
// EDIT & HAPUS KOMENTAR
// =====================================================
if ($aksi === 'edit' || $aksi === 'hapus') {
    $commentId = (int) ($_POST['comment_id'] ?? 0);

    $stmt = $connect->prepare("SELECT post_id, user_id FROM comments WHERE comment_id = ?");
    $stmt->bind_param("i", $commentId);
    $stmt->execute();
    $komentar = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$komentar) {
        header("location: ../user/community.php");
        exit;
    }

    $postId = $komentar['post_id'];

    // HAPUS: hanya pemilik komentar atau admin
    if ($aksi === 'hapus') {
        if ($komentar['user_id'] != $userId && $_SESSION['role'] !== 'admin') {
            header("location: ../user/community.php?pesan=tidakberhak#post-$postId");
            exit;
        }

        $stmt = $connect->prepare("DELETE FROM comments WHERE comment_id = ?");
        $stmt->bind_param("i", $commentId);
        $stmt->execute();
        $stmt->close();

        header("location: ../user/community.php?pesan=komentarhapus#post-$postId");
        exit;
    }

    // EDIT: hanya pemilik komentar
    if ($komentar['user_id'] != $userId) {
        header("location: ../user/community.php?pesan=tidakberhak#post-$postId");
        exit;
    }

    $isiKomentar = trim($_POST['isi_komentar'] ?? '');

    if ($isiKomentar === '') {
        header("location: ../user/community.php?pesan=komentarkosong#post-$postId");
        exit;
    }

    $stmt = $connect->prepare("UPDATE comments SET isi_komentar = ?, updated_at = NOW() WHERE comment_id = ?");
    $stmt->bind_param("si", $isiKomentar, $commentId);
    $stmt->execute();
    $stmt->close();

    header("location: ../user/community.php?pesan=komentaredit#post-$postId");
    exit;
}

// =====================================================
// TAMBAH KOMENTAR
// =====================================================
$postId      = (int) ($_POST['post_id'] ?? 0);
$isiKomentar = trim($_POST['isi_komentar'] ?? '');

if ($isiKomentar === '') {
    header("location: ../user/community.php?pesan=komentarkosong#post-$postId");
    exit;
}

// Pastikan postingan yang dikomentari memang ada
$stmt = $connect->prepare("SELECT post_id FROM posts WHERE post_id = ?");
$stmt->bind_param("i", $postId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    header("location: ../user/community.php");
    exit;
}
$stmt->close();

$stmt = $connect->prepare("INSERT INTO comments (post_id, user_id, isi_komentar) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $postId, $userId, $isiKomentar);
$stmt->execute();
$stmt->close();

header("location: ../user/community.php#post-$postId");
exit;
?>
