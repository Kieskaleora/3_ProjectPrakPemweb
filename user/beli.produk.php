<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

include '../config/connection.php';
$tema = (($_COOKIE['tema'] ?? '') === 'dark') ? 'dark' : 'light';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $connect->prepare("SELECT p.product_id, p.nama_produk, p.deskripsi, p.harga, p.stok, p.gambar, c.nama_kategori
                           FROM products p
                           INNER JOIN categories c ON p.category_id = c.category_id
                           WHERE p.product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$produk) {
    header("location: katalog.php");
    exit;
}

// Alamat user untuk ditampilkan sebagai alamat pengiriman
$stmt = $connect->prepare("SELECT alamat FROM users WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $tema ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.jpg">
    <title><?= htmlspecialchars($produk['nama_produk']) ?> - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="katalog.php">Toko PetSmart</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($produk['nama_produk']) ?></li>
            </ol>
        </nav>

        <?php
        if (isset($_GET['pesan'])) {
            $p = $_GET['pesan'];
            if ($p == 'stokkurang') echo '<div class="alert alert-danger">Stok tidak mencukupi untuk jumlah yang diminta.</div>';
            if ($p == 'jumlah')     echo '<div class="alert alert-danger">Jumlah beli tidak valid.</div>';
            if ($p == 'gagal')      echo '<div class="alert alert-danger">Pesanan gagal diproses, coba lagi.</div>';
        }
        ?>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-body">
                    <?php if (!empty($produk['gambar'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($produk['gambar']) ?>" class="product-detail-img" alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
                    <?php else: ?>
                        <div class="product-img-placeholder rounded">🐾</div>
                    <?php endif; ?>
                    <span class="badge text-bg-info align-self-start mt-3"><?= htmlspecialchars($produk['nama_kategori']) ?></span>
                    <h3 class="mt-2"><?= htmlspecialchars($produk['nama_produk']) ?></h3>
                    <p class="harga fs-4 mb-2">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
                    <p class="mb-2">Stok tersedia: <strong><?= $produk['stok'] ?></strong></p>
                    <p class="post-body text-muted mb-0"><?= htmlspecialchars($produk['deskripsi']) ?></p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-body">
                    <h5 class="mb-3">Form Checkout</h5>

                    <?php if ($produk['stok'] > 0): ?>
                    <form action="../logic/beliController.php" method="POST" id="formBeli">
                        <div class="js-error text-danger small mb-2"></div>
                        <input type="hidden" name="product_id" value="<?= $produk['product_id'] ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga Satuan</label>
                            <input type="text" class="form-control" value="Rp <?= number_format($produk['harga'], 0, ',', '.') ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah" class="form-label fw-semibold">Jumlah Beli</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" value="1" min="1"
                                max="<?= $produk['stok'] ?>" data-harga="<?= $produk['harga'] ?>" data-stok="<?= $produk['stok'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Pengiriman</label>
                            <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
                        </div>

                        <div class="total-box">
                            <span>Total Harga</span>
                            <strong id="totalHarga">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></strong>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Buat Pesanan</button>
                    </form>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0">Maaf, stok produk ini sedang habis.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
