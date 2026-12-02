<?php
session_start();
require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/upload.helper.php';

if (!isset($_SESSION['usn']) || $_SESSION['role'] !== 'admin') {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

$aksi = $_POST['aksi'] ?? '';

// =====================================================
// HAPUS PRODUK
// =====================================================
if ($aksi === 'hapus') {
    $productId = (int) ($_POST['product_id'] ?? 0);

    $stmt = $connect->prepare("SELECT gambar FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $produk = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$produk) {
        header("location: ../admin/kelola.produk.php?pesan=tidakada");
        exit;
    }

    // Produk yang sudah pernah dipesan tidak boleh dihapus (menjaga riwayat pesanan)
    $stmt = $connect->prepare("SELECT order_id FROM orders WHERE product_id = ? LIMIT 1");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        header("location: ../admin/kelola.produk.php?pesan=adapesanan");
        exit;
    }
    $stmt->close();

    $stmt = $connect->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $stmt->close();

    hapusGambar($produk['gambar']);

    header("location: ../admin/kelola.produk.php?pesan=hapusberhasil");
    exit;
}

// =====================================================
// UPDATE STOK CEPAT (dari Dashboard Admin)
// =====================================================
if ($aksi === 'stok') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    $stok      = (int) ($_POST['stok'] ?? -1);

    if ($stok < 0) {
        header("location: ../admin/dashboard.php?pesan=stoktidakvalid");
        exit;
    }

    $stmt = $connect->prepare("UPDATE products SET stok = ? WHERE product_id = ?");
    $stmt->bind_param("ii", $stok, $productId);
    $stmt->execute();
    $stmt->close();

    header("location: ../admin/dashboard.php?pesan=stokberhasil");
    exit;
}

// =====================================================
// TAMBAH & EDIT PRODUK (validasi input sama)
// =====================================================
if ($aksi !== 'tambah' && $aksi !== 'edit') {
    header("location: ../admin/kelola.produk.php");
    exit;
}

$productId  = (int) ($_POST['product_id'] ?? 0);
$namaProduk = trim($_POST['nama_produk'] ?? '');
$categoryId = (int) ($_POST['category_id'] ?? 0);
$deskripsi  = trim($_POST['deskripsi'] ?? '');
$harga      = (int) ($_POST['harga'] ?? 0);
$stok       = (int) ($_POST['stok'] ?? -1);

// Halaman asal untuk redirect jika gagal
$halamanForm = ($aksi === 'tambah') ? "../admin/tambah.produk.php" : "../admin/edit.produk.php?id=$productId";
$pemisah     = ($aksi === 'tambah') ? '?' : '&';

if ($namaProduk === '' || $categoryId <= 0 || $deskripsi === '' || $harga <= 0 || $stok < 0) {
    header("location: {$halamanForm}{$pemisah}pesan=kosong");
    exit;
}

// Pastikan kategori yang dipilih ada
$stmt = $connect->prepare("SELECT category_id FROM categories WHERE category_id = ?");
$stmt->bind_param("i", $categoryId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    header("location: {$halamanForm}{$pemisah}pesan=kosong");
    exit;
}
$stmt->close();

$gambarBaru = uploadGambar($_FILES['gambar'] ?? null);

if ($gambarBaru === false) {
    header("location: {$halamanForm}{$pemisah}pesan=gambar");
    exit;
}

if ($aksi === 'tambah') {
    $gambar = ($gambarBaru === '') ? null : $gambarBaru;

    $stmt = $connect->prepare("INSERT INTO products (category_id, nama_produk, deskripsi, harga, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issiis", $categoryId, $namaProduk, $deskripsi, $harga, $stok, $gambar);
    $stmt->execute();
    $stmt->close();

    header("location: ../admin/kelola.produk.php?pesan=tambahberhasil");
    exit;
}

// EDIT: ambil gambar lama dulu
$stmt = $connect->prepare("SELECT gambar FROM products WHERE product_id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$lama = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$lama) {
    hapusGambar($gambarBaru);
    header("location: ../admin/kelola.produk.php?pesan=tidakada");
    exit;
}

// Jika tidak upload gambar baru, pakai gambar lama
$gambar = ($gambarBaru === '') ? $lama['gambar'] : $gambarBaru;

$stmt = $connect->prepare("UPDATE products SET category_id = ?, nama_produk = ?, deskripsi = ?, harga = ?, stok = ?, gambar = ? WHERE product_id = ?");
$stmt->bind_param("issiisi", $categoryId, $namaProduk, $deskripsi, $harga, $stok, $gambar, $productId);
$stmt->execute();
$stmt->close();

// Hapus file gambar lama jika sudah diganti
if ($gambarBaru !== '') {
    hapusGambar($lama['gambar']);
}

header("location: ../admin/kelola.produk.php?pesan=editberhasil");
exit;
?>
