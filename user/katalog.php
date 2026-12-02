<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

include '../config/connection.php';
$tema = (($_COOKIE['tema'] ?? '') === 'dark') ? 'dark' : 'light';

$kategori = (int) ($_GET['kategori'] ?? 0);
$cari     = trim($_GET['cari'] ?? '');
$likeCari = '%' . $cari . '%';

// Daftar kategori untuk dropdown filter
$daftarKategori = $connect->query("SELECT category_id, nama_kategori FROM categories ORDER BY nama_kategori ASC");

// Katalog produk: INNER JOIN products & categories + filter kategori + pencarian
$stmt = $connect->prepare("SELECT p.product_id, p.nama_produk, p.deskripsi, p.harga, p.stok, p.gambar, c.nama_kategori
                           FROM products p
                           INNER JOIN categories c ON p.category_id = c.category_id
                           WHERE (? = 0 OR p.category_id = ?)
                             AND p.nama_produk LIKE ?
                           ORDER BY p.nama_produk ASC");
$stmt->bind_param("iis", $kategori, $kategori, $likeCari);
$stmt->execute();
$produk = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $tema ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.jpg">
    <title>Toko PetSmart - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="page-title">
            <h3>🛒 Toko PetSmart</h3>
        </div>

        <form action="katalog.php" method="GET" class="card card-body mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="cari" class="form-label small fw-semibold">Cari Produk</label>
                    <input type="text" name="cari" id="cari" class="form-control" placeholder="Contoh: makanan kucing" value="<?= htmlspecialchars($cari) ?>">
                </div>
                <div class="col-md-4">
                    <label for="kategori" class="form-label small fw-semibold">Kategori</label>
                    <select name="kategori" id="kategori" class="form-select">
                        <option value="0">Semua Kategori</option>
                        <?php while ($kat = $daftarKategori->fetch_assoc()): ?>
                            <option value="<?= $kat['category_id'] ?>" <?= $kategori == $kat['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kat['nama_kategori']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="katalog.php" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </div>
        </form>

        <p class="text-muted small">Menampilkan <?= $produk->num_rows ?> produk</p>

        <div class="row g-4">
            <?php if ($produk->num_rows > 0): ?>
                <?php while ($row = $produk->fetch_assoc()): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="product-img" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                        <?php else: ?>
                            <div class="product-img-placeholder">🐾</div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-info align-self-start mb-2"><?= htmlspecialchars($row['nama_kategori']) ?></span>
                            <h6 class="card-title"><?= htmlspecialchars($row['nama_produk']) ?></h6>
                            <p class="small text-muted mb-2"><?= htmlspecialchars(mb_strimwidth($row['deskripsi'], 0, 70, '...')) ?></p>
                            <p class="harga mb-1">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                            <p class="small mb-3">
                                Stok:
                                <?php if ($row['stok'] > 0): ?>
                                    <span class="text-success fw-semibold"><?= $row['stok'] ?></span>
                                <?php else: ?>
                                    <span class="text-danger fw-semibold">Habis</span>
                                <?php endif; ?>
                            </p>
                            <?php if ($row['stok'] > 0): ?>
                                <a href="beli.produk.php?id=<?= $row['product_id'] ?>" class="btn btn-primary btn-sm mt-auto">Beli</a>
                            <?php else: ?>
                                <button type="button" class="btn btn-secondary btn-sm mt-auto" disabled>Stok Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning">Produk tidak ditemukan.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
