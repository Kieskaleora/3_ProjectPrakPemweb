<?php
session_start();
require_once __DIR__ . '/../config/connection.php';

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$jumlah    = (int) ($_POST['jumlah'] ?? 0);
$userId    = $_SESSION['id'];

if ($productId <= 0) {
    header("location: ../user/katalog.php");
    exit;
}

if ($jumlah < 1) {
    header("location: ../user/beli.produk.php?id=$productId&pesan=jumlah");
    exit;
}

$connect->begin_transaction();

// 1. Ambil harga & stok terbaru (FOR UPDATE mengunci baris selama transaksi)
$stmt = $connect->prepare("SELECT harga, stok FROM products WHERE product_id = ? FOR UPDATE");
$stmt->bind_param("i", $productId);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$produk) {
    $connect->rollback();
    header("location: ../user/katalog.php");
    exit;
}

// 2. Validasi stok
if ($jumlah > $produk['stok']) {
    $connect->rollback();
    header("location: ../user/beli.produk.php?id=$productId&pesan=stokkurang");
    exit;
}

// 3. Hitung total harga di server (tidak percaya nilai dari browser)
$totalHarga = $produk['harga'] * $jumlah;
$status     = 'menunggu_konfirmasi';

// 4. Simpan pesanan
$stmt = $connect->prepare("INSERT INTO orders (user_id, product_id, jumlah, total_harga, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iiiis", $userId, $productId, $jumlah, $totalHarga, $status);
$simpan = $stmt->execute();
$stmt->close();

// 5. Kurangi stok
$stmt = $connect->prepare("UPDATE products SET stok = stok - ? WHERE product_id = ?");
$stmt->bind_param("ii", $jumlah, $productId);
$kurangi = $stmt->execute();
$stmt->close();

if ($simpan && $kurangi) {
    $connect->commit();
    header("location: ../user/pesanan.php?pesan=berhasil");
} else {
    $connect->rollback();
    header("location: ../user/beli.produk.php?id=$productId&pesan=gagal");
}
exit;
?>
