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

# menampilkan semua produk yang ada di database
include '../config/connection.php';
$tema = (($_COOKIE['tema'] ?? '') === 'dark') ? 'dark' : 'light';

$sql = "SELECT p.product_id, p.nama_produk, p.harga, p.stok, p.gambar, c.nama_kategori
        FROM products p
        INNER JOIN categories c ON p.category_id = c.category_id
        ORDER BY p.product_id DESC";
$result = $connect->query($sql);
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $tema ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.jpg">
    <title>Kelola Produk - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="page-title">
            <h3>🦴 Kelola Produk</h3>
            <a href="tambah.produk.php" class="btn btn-primary">+ Tambah Produk</a>
        </div>

        <?php
        if (isset($_GET['pesan'])) {
            $p = $_GET['pesan'];
            if ($p == 'tambahberhasil') echo '<div class="alert alert-success">Produk berhasil ditambahkan.</div>';
            if ($p == 'editberhasil')   echo '<div class="alert alert-success">Produk berhasil diperbarui.</div>';
            if ($p == 'hapusberhasil')  echo '<div class="alert alert-success">Produk berhasil dihapus.</div>';
            if ($p == 'adapesanan')     echo '<div class="alert alert-danger">Produk tidak bisa dihapus karena sudah memiliki riwayat pesanan. Ubah stok menjadi 0 jika ingin menonaktifkan.</div>';
            if ($p == 'tidakada')       echo '<div class="alert alert-danger">Produk tidak ditemukan.</div>';
        }
        ?>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?php if (!empty($row['gambar'])): ?>
                                        <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="thumb-admin" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                                <td><span class="badge text-bg-info"><?= htmlspecialchars($row['nama_kategori']) ?></span></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="badge text-bg-<?= $row['stok'] == 0 ? 'danger' : ($row['stok'] <= 5 ? 'warning' : 'success') ?>"><?= $row['stok'] ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="edit.produk.php?id=<?= $row['product_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="../logic/produkController.php" method="POST" class="form-hapus" data-konfirmasi="Hapus produk <?= htmlspecialchars($row['nama_produk']) ?>?">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada produk.</td>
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
