<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

include '../config/connection.php';
$tema = (($_COOKIE['tema'] ?? '') === 'dark') ? 'dark' : 'light';

// 4 produk terbaru (INNER JOIN products & categories)
$sqlProduk = "SELECT p.product_id, p.nama_produk, p.harga, p.stok, p.gambar, c.nama_kategori
              FROM products p
              INNER JOIN categories c ON p.category_id = c.category_id
              ORDER BY p.product_id DESC
              LIMIT 4";
$produkTerbaru = $connect->query($sqlProduk);

// 3 postingan komunitas terbaru (INNER JOIN posts & users)
$sqlPost = "SELECT po.post_id, po.judul, po.created_at, u.nama
            FROM posts po
            INNER JOIN users u ON po.user_id = u.user_id
            ORDER BY po.created_at DESC
            LIMIT 3";
$postTerbaru = $connect->query($sqlPost);
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $tema ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.jpg">
    <title>Homepage - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="hero">
            <h2 class="fw-bold">Halo, <?= htmlspecialchars($_SESSION['nama'] ?? $_SESSION['usn']) ?>! 🐶🐱</h2>
            <p class="mb-4">Belanja kebutuhan hewan peliharaan dan berbagi cerita bersama komunitas pecinta hewan.</p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="katalog.php" class="btn btn-light fw-semibold">Belanja Sekarang</a>
                <a href="community.php" class="btn btn-outline-light fw-semibold">Masuk Komunitas</a>
            </div>
        </div>

        <div class="page-title">
            <h3>Produk Terbaru</h3>
            <a href="katalog.php" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
        </div>

        <div class="row g-4 mb-5">
            <?php if ($produkTerbaru->num_rows > 0): ?>
                <?php while ($row = $produkTerbaru->fetch_assoc()): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="product-img" alt="<?= htmlspecialchars($row['nama_produk']) ?>">
                        <?php else: ?>
                            <div class="product-img-placeholder">🐾</div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-bg-info align-self-start mb-2"><?= htmlspecialchars($row['nama_kategori']) ?></span>
                            <h6 class="card-title"><?= htmlspecialchars($row['nama_produk']) ?></h6>
                            <p class="harga mb-3">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                            <a href="beli.produk.php?id=<?= $row['product_id'] ?>" class="btn btn-primary btn-sm mt-auto">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-muted">Belum ada produk.</p>
            <?php endif; ?>
        </div>

        <div class="page-title">
            <h3>Obrolan Komunitas Terbaru</h3>
            <a href="community.php" class="btn btn-outline-primary btn-sm">Buka Komunitas</a>
        </div>

        <div class="card">
            <ul class="list-group list-group-flush">
                <?php if ($postTerbaru->num_rows > 0): ?>
                    <?php while ($post = $postTerbaru->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <a href="community.php#post-<?= $post['post_id'] ?>" class="fw-semibold text-decoration-none"><?= htmlspecialchars($post['judul']) ?></a>
                            <div class="small text-muted">oleh <?= htmlspecialchars($post['nama']) ?></div>
                        </div>
                        <span class="small text-muted"><?= date('d M Y H:i', strtotime($post['created_at'])) ?></span>
                    </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li class="list-group-item text-muted">Belum ada postingan.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
