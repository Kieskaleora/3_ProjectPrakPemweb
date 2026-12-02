<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

include '../config/connection.php';
$tema = (($_COOKIE['tema'] ?? '') === 'dark') ? 'dark' : 'light';

// Riwayat pesanan: INNER JOIN orders, products, users
$stmt = $connect->prepare("SELECT o.order_id, o.jumlah, o.total_harga, o.status, o.tanggal_order,
                                  p.nama_produk, u.nama
                           FROM orders o
                           INNER JOIN products p ON o.product_id = p.product_id
                           INNER JOIN users u ON o.user_id = u.user_id
                           WHERE o.user_id = ?
                           ORDER BY o.tanggal_order DESC");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$pesanan = $stmt->get_result();

// Warna badge & label tiap status
$badgeStatus = [
    'menunggu_konfirmasi' => ['warning', 'Menunggu Konfirmasi'],
    'diproses'            => ['info', 'Diproses'],
    'dikirim'             => ['primary', 'Dikirim'],
    'selesai'             => ['success', 'Selesai'],
    'dibatalkan'          => ['danger', 'Dibatalkan'],
];
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $tema ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.jpg">
    <title>Pesanan Saya - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="page-title">
            <h3>📦 Pesanan Saya</h3>
            <a href="katalog.php" class="btn btn-primary btn-sm">+ Belanja Lagi</a>
        </div>

        <?php
        if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil') {
            echo '<div class="alert alert-success">Pesanan berhasil dibuat dan menunggu konfirmasi admin.</div>';
        }
        ?>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($pesanan->num_rows > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = $pesanan->fetch_assoc()): ?>
                                <?php $badge = $badgeStatus[$row['status']]; ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= date('d M Y H:i', strtotime($row['tanggal_order'])) ?></td>
                                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                                    <td>Rp <?= number_format($row['total_harga'] / $row['jumlah'], 0, ',', '.') ?></td>
                                    <td><?= $row['jumlah'] ?></td>
                                    <td class="fw-semibold">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                    <td><span class="badge text-bg-<?= $badge[0] ?>"><?= $badge[1] ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
