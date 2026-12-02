<?php
session_start();
require_once __DIR__ . '/../config/connection.php';

if (!isset($_SESSION['usn']) || $_SESSION['role'] !== 'admin') {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

$orderId     = (int) ($_POST['order_id'] ?? 0);
$statusBaru  = $_POST['status'] ?? '';
$statusValid = ['menunggu_konfirmasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

// Halaman asal: dashboard atau halaman kelola pesanan
$halaman = (($_POST['dari'] ?? '') === 'dashboard') ? '../admin/dashboard.php' : '../admin/kelola.pesanan.php';

if (!in_array($statusBaru, $statusValid)) {
    header("location: {$halaman}?pesan=tidakvalid");
    exit;
}

$connect->begin_transaction();

$stmt = $connect->prepare("SELECT product_id, jumlah, status FROM orders WHERE order_id = ? FOR UPDATE");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    $connect->rollback();
    header("location: $halaman");
    exit;
}

// Pesanan yang sudah selesai / dibatalkan bersifat final
if ($order['status'] === 'selesai' || $order['status'] === 'dibatalkan') {
    $connect->rollback();
    header("location: {$halaman}?pesan=final");
    exit;
}

$stmt = $connect->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
$stmt->bind_param("si", $statusBaru, $orderId);
$stmt->execute();
$stmt->close();

// Jika dibatalkan, kembalikan stok produk
if ($statusBaru === 'dibatalkan') {
    $stmt = $connect->prepare("UPDATE products SET stok = stok + ? WHERE product_id = ?");
    $stmt->bind_param("ii", $order['jumlah'], $order['product_id']);
    $stmt->execute();
    $stmt->close();
}

$connect->commit();

header("location: {$halaman}?pesan=berhasil");
exit;
?>
