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

// Statistik ringkas
$totalProduk   = $connect->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$totalKategori = $connect->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()['total'];
$totalUser     = $connect->query("SELECT COUNT(*) AS total FROM users WHERE role = 'user'")->fetch_assoc()['total'];
$pesananBaru   = $connect->query("SELECT COUNT(*) AS total FROM orders WHERE status = 'menunggu_konfirmasi'")->fetch_assoc()['total'];
$pendapatan    = $connect->query("SELECT COALESCE(SUM(total_harga), 0) AS total FROM orders WHERE status = 'selesai'")->fetch_assoc()['total'];

// 5 pesanan terbaru (INNER JOIN orders, products, users)
$sqlTerbaru = "SELECT o.order_id, o.jumlah, o.total_harga, o.status, o.tanggal_order, p.nama_produk, u.nama
               FROM orders o
               INNER JOIN products p ON o.product_id = p.product_id
               INNER JOIN users u ON o.user_id = u.user_id
               ORDER BY o.tanggal_order DESC
               LIMIT 5";
$pesananTerbaru = $connect->query($sqlTerbaru);

// Produk dengan stok menipis
$stokMenipis = $connect->query("SELECT product_id, nama_produk, stok FROM products WHERE stok <= 5 ORDER BY stok ASC");

// 5 produk terlaris (INNER JOIN orders & products, pesanan batal tidak dihitung)
$sqlTerlaris = "SELECT p.nama_produk, p.gambar, SUM(o.jumlah) AS terjual
                FROM orders o
                INNER JOIN products p ON o.product_id = p.product_id
                WHERE o.status <> 'dibatalkan'
                GROUP BY o.product_id, p.nama_produk, p.gambar
                ORDER BY terjual DESC
                LIMIT 5";
$produkTerlaris = $connect->query($sqlTerlaris);

// Ringkasan komunitas
$totalPost     = $connect->query("SELECT COUNT(*) AS total FROM posts")->fetch_assoc()['total'];
$totalKomentar = $connect->query("SELECT COUNT(*) AS total FROM comments")->fetch_assoc()['total'];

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
    <title>Dashboard Admin - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="page-title">
            <h3>📊 Dashboard Admin</h3>
            <span class="text-muted small"><?= date('d M Y') ?></span>
        </div>

        <?php
        if (isset($_GET['pesan'])) {
            $p = $_GET['pesan'];
            if ($p == 'berhasil')        echo '<div class="alert alert-success">Status pesanan berhasil diperbarui.</div>';
            if ($p == 'final')           echo '<div class="alert alert-danger">Pesanan yang sudah selesai/dibatalkan tidak dapat diubah.</div>';
            if ($p == 'tidakvalid')      echo '<div class="alert alert-danger">Status tidak valid.</div>';
            if ($p == 'stokberhasil')    echo '<div class="alert alert-success">Stok produk berhasil diperbarui.</div>';
            if ($p == 'stoktidakvalid')  echo '<div class="alert alert-danger">Stok tidak boleh kurang dari 0.</div>';
        }
        ?>

        <!-- AKSI CEPAT (KONTROL TOKO) -->
        <div class="card card-body mb-4">
            <h5 class="mb-3">⚡ Aksi Cepat</h5>
            <div class="row g-2">
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="tambah.produk.php" class="btn btn-primary w-100 quick-action">➕<br>Tambah Produk</a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="kelola.produk.php" class="btn btn-outline-primary w-100 quick-action">🦴<br>Kelola Produk</a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="kelola.kategori.php" class="btn btn-outline-primary w-100 quick-action">🏷️<br>Kelola Kategori</a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="kelola.pesanan.php?status=menunggu_konfirmasi" class="btn btn-outline-warning w-100 quick-action">🔔<br>Pesanan Baru (<?= $pesananBaru ?>)</a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="../user/katalog.php" class="btn btn-outline-secondary w-100 quick-action">🛒<br>Lihat Toko</a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="../user/community.php" class="btn btn-outline-secondary w-100 quick-action">💬<br>Komunitas (<?= $totalPost ?> post, <?= $totalKomentar ?> komentar)</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg">
                <a href="kelola.produk.php" class="text-decoration-none">
                    <div class="card stat-card h-100">
                        <div class="stat-icon">🦴</div>
                        <div>
                            <div class="small text-muted">Produk</div>
                            <h4><?= $totalProduk ?></h4>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg">
                <a href="kelola.kategori.php" class="text-decoration-none">
                    <div class="card stat-card h-100">
                        <div class="stat-icon">🏷️</div>
                        <div>
                            <div class="small text-muted">Kategori</div>
                            <h4><?= $totalKategori ?></h4>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg">
                <div class="card stat-card h-100">
                    <div class="stat-icon">👥</div>
                    <div>
                        <div class="small text-muted">Pelanggan</div>
                        <h4><?= $totalUser ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg">
                <a href="kelola.pesanan.php" class="text-decoration-none">
                    <div class="card stat-card h-100">
                        <div class="stat-icon">🔔</div>
                        <div>
                            <div class="small text-muted">Pesanan Baru</div>
                            <h4><?= $pesananBaru ?></h4>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-lg">
                <div class="card stat-card h-100">
                    <div class="stat-icon">💰</div>
                    <div>
                        <div class="small text-muted">Pendapatan (Selesai)</div>
                        <h4>Rp <?= number_format($pendapatan, 0, ',', '.') ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Pesanan Terbaru</h5>
                        <a href="kelola.pesanan.php" class="btn btn-outline-primary btn-sm">Kelola</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Pemesan</th>
                                    <th>Produk</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Ubah Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($pesananTerbaru->num_rows > 0): ?>
                                    <?php while ($row = $pesananTerbaru->fetch_assoc()): ?>
                                        <?php $badge = $badgeStatus[$row['status']]; ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama']) ?></td>
                                            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                                            <td><?= $row['jumlah'] ?></td>
                                            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                            <td><span class="badge text-bg-<?= $badge[0] ?>"><?= $badge[1] ?></span></td>
                                            <td>
                                                <?php if ($row['status'] === 'selesai' || $row['status'] === 'dibatalkan'): ?>
                                                    <span class="small text-muted">Final</span>
                                                <?php else: ?>
                                                <form action="../logic/pesananController.php" method="POST" class="d-flex gap-1">
                                                    <input type="hidden" name="dari" value="dashboard">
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
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-body">
                    <h5 class="mb-3">⚠️ Stok Menipis (≤ 5)</h5>
                    <?php if ($stokMenipis->num_rows > 0): ?>
                        <ul class="list-group list-group-flush">
                            <?php while ($row = $stokMenipis->fetch_assoc()): ?>
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <a href="edit.produk.php?id=<?= $row['product_id'] ?>" class="text-decoration-none"><?= htmlspecialchars($row['nama_produk']) ?></a>
                                    <span class="badge text-bg-<?= $row['stok'] == 0 ? 'danger' : 'warning' ?>"><?= $row['stok'] ?></span>
                                </div>
                                <form action="../logic/produkController.php" method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="aksi" value="stok">
                                    <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                    <input type="number" name="stok" class="form-control form-control-sm" min="0" value="<?= $row['stok'] ?>" required>
                                    <button type="submit" class="btn btn-outline-success btn-sm">Update</button>
                                </form>
                            </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0">Semua stok aman.</p>
                    <?php endif; ?>
                </div>

                <div class="card card-body mt-4">
                    <h5 class="mb-3">🏆 Produk Terlaris</h5>
                    <?php if ($produkTerlaris->num_rows > 0): ?>
                        <ul class="list-group list-group-flush">
                            <?php $rank = 1; ?>
                            <?php while ($row = $produkTerlaris->fetch_assoc()): ?>
                            <li class="list-group-item d-flex align-items-center gap-2 px-0">
                                <span class="fw-bold text-muted"><?= $rank++ ?>.</span>
                                <?php if (!empty($row['gambar'])): ?>
                                    <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="thumb-sm" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                                <?php endif; ?>
                                <span class="flex-grow-1 small"><?= htmlspecialchars($row['nama_produk']) ?></span>
                                <span class="badge text-bg-success"><?= $row['terjual'] ?> terjual</span>
                            </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted mb-0">Belum ada produk terjual.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
