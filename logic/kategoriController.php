<?php
session_start();
require_once __DIR__ . '/../config/connection.php';

if (!isset($_SESSION['usn']) || $_SESSION['role'] !== 'admin') {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

$aksi         = $_POST['aksi'] ?? '';
$categoryId   = (int) ($_POST['category_id'] ?? 0);
$namaKategori = trim($_POST['nama_kategori'] ?? '');

// =====================================================
// HAPUS KATEGORI
// =====================================================
if ($aksi === 'hapus') {
    // Kategori yang masih dipakai produk tidak boleh dihapus
    $stmt = $connect->prepare("SELECT product_id FROM products WHERE category_id = ? LIMIT 1");
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        header("location: ../admin/kelola.kategori.php?pesan=adaproduk");
        exit;
    }
    $stmt->close();

    $stmt = $connect->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $stmt->close();

    header("location: ../admin/kelola.kategori.php?pesan=hapusberhasil");
    exit;
}

// =====================================================
// TAMBAH & EDIT KATEGORI
// =====================================================
if ($aksi !== 'tambah' && $aksi !== 'edit') {
    header("location: ../admin/kelola.kategori.php");
    exit;
}

$halamanForm = ($aksi === 'edit') ? "../admin/kelola.kategori.php?edit=$categoryId&" : "../admin/kelola.kategori.php?";

if ($namaKategori === '') {
    header("location: {$halamanForm}pesan=kosong");
    exit;
}

// Cek nama kategori kembar (selain dirinya sendiri saat edit)
$stmt = $connect->prepare("SELECT category_id FROM categories WHERE nama_kategori = ? AND category_id <> ?");
$stmt->bind_param("si", $namaKategori, $categoryId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    header("location: {$halamanForm}pesan=duplikat");
    exit;
}
$stmt->close();

if ($aksi === 'tambah') {
    $stmt = $connect->prepare("INSERT INTO categories (nama_kategori) VALUES (?)");
    $stmt->bind_param("s", $namaKategori);
    $stmt->execute();
    $stmt->close();

    header("location: ../admin/kelola.kategori.php?pesan=tambahberhasil");
    exit;
}

$stmt = $connect->prepare("UPDATE categories SET nama_kategori = ? WHERE category_id = ?");
$stmt->bind_param("si", $namaKategori, $categoryId);
$stmt->execute();
$stmt->close();

header("location: ../admin/kelola.kategori.php?pesan=editberhasil");
exit;
?>
