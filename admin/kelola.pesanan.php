<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("location: ../user/homepage.php");
    exit;
}

include '../config/connection.php';
$tema = (($_COOKIE['tema'] ?? '') === 'dark') ? 'dark' : 'light';

$badgeStatus = [
    'menunggu_konfirmasi' => ['warning', 'Menunggu Konfirmasi'],
    'diproses'            => ['info', 'Diproses'],
    'dikirim'             => ['primary', 'Dikirim'],
    'selesai'             => ['success', 'Selesai'],
    'dibatalkan'          => ['danger', 'Dibatalkan'],
];

// Filter status (hanya menerima status yang terdaftar)
$filter = $_GET['status'] ?? '';
if (!array_key_exists($filter, $badgeStatus)) {
    $filter = '';
}

// Pesanan masuk: INNER JOIN orders, products, users
$stmt = $connect->prepare("SELECT o.order_id, o.jumlah, o.total_harga, o.status, o.tanggal_order,
                                  p.nama_produk, u.nama, u.alamat
                           FROM orders o
                           INNER JOIN products p ON o.product_id = p.product_id
                           INNER JOIN users u ON o.user_id = u.user_id
                           WHERE (? = '' OR o.status = ?)
                           ORDER BY o.tanggal_order DESC");
$stmt->bind_param("ss", $filter, $filter);
$stmt->execute();
$pesanan = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $tema ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.jpg">
    <title>Kelola Pesanan - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="page-title">
            <h3>🔔 Kelola Pesanan</h3>
            <form action="kelola.pesanan.php" method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <?php foreach ($badgeStatus as $kode => $info): ?>
                        <option value="<?= $kode ?>" <?= $filter === $kode ? 'selected' : '' ?>><?= $info[1] ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>

        <?php
        if (isset($_GET['pesan'])) {
            $p = $_GET['pesan'];
            if ($p == 'berhasil')    echo '<div class="alert alert-success">Status pesanan berhasil diperbarui.</div>';
            if ($p == 'final')       echo '<div class="alert alert-danger">Pesanan yang sudah selesai/dibatalkan tidak dapat diubah.</div>';
            if ($p == 'tidakvalid')  echo '<div class="alert alert-danger">Status tidak valid.</div>';
        }
        ?>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Pemesan</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($pesanan->num_rows > 0): ?>
                            <?php while ($row = $pesanan->fetch_assoc()): ?>
                                <?php $badge = $badgeStatus[$row['status']]; ?>
                                <tr>
                                    <td>#<?= $row['order_id'] ?></td>
                                    <td class="small"><?= date('d M Y H:i', strtotime($row['tanggal_order'])) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($row['alamat']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                                    <td><?= $row['jumlah'] ?></td>
                                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                    <td><span class="badge text-bg-<?= $badge[0] ?>"><?= $badge[1] ?></span></td>
                                    <td>
                                        <?php if ($row['status'] === 'selesai' || $row['status'] === 'dibatalkan'): ?>
                                            <span class="small text-muted">Final</span>
                                        <?php else: ?>
                                        <form action="../logic/pesananController.php" method="POST" class="d-flex gap-1">
                                            <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                                            <select name="status" class="form-select form-select-sm">
                                                <?php foreach ($badgeStatus as $kode => $info): ?>
                                                    <option value="<?= $kode ?>" <?= $row['status'] === $kode ? 'selected' : '' ?>><?= $info[1] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                                        </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Tidak ada pesanan.</td>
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
