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

$id = (int) ($_GET['id'] ?? 0);

$stmt = $connect->prepare("SELECT product_id, category_id, nama_produk, deskripsi, harga, stok, gambar FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$produk = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$produk) {
    header("location: kelola.produk.php?pesan=tidakada");
    exit;
}

$daftarKategori = $connect->query("SELECT category_id, nama_kategori FROM categories ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $tema ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.jpg">
    <title>Edit Produk - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="page-title">
                    <h3>✏️ Edit Produk</h3>
                    <a href="kelola.produk.php" class="btn btn-outline-secondary btn-sm">Kembali</a>
                </div>

                <?php
                if (isset($_GET['pesan'])) {
                    $p = $_GET['pesan'];
                    if ($p == 'kosong') echo '<div class="alert alert-danger">Semua kolom wajib diisi dengan benar.</div>';
                    if ($p == 'gambar') echo '<div class="alert alert-danger">Gambar harus JPG/PNG/GIF/WEBP dan maksimal 2 MB.</div>';
                }
                ?>

                <div class="card card-body">
                    <form action="../logic/produkController.php" method="POST" enctype="multipart/form-data" id="formProduk">
                        <div class="js-error mb-2"></div>
                        <input type="hidden" name="aksi" value="edit">
                        <input type="hidden" name="product_id" value="<?= $produk['product_id'] ?>">

                        <div class="mb-3">
                            <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                            <input type="text" name="nama_produk" id="nama_produk" class="form-control" maxlength="150"
                                value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-semibold">Kategori</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php while ($kat = $daftarKategori->fetch_assoc()): ?>
                                    <option value="<?= $kat['category_id'] ?>" <?= $kat['category_id'] == $produk['category_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kat['nama_kategori']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                                <input type="number" name="harga" id="harga" class="form-control" min="1" value="<?= $produk['harga'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="stok" class="form-label fw-semibold">Stok</label>
                                <input type="number" name="stok" id="stok" class="form-control" min="0" value="<?= $produk['stok'] ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="form-label fw-semibold">Ganti Gambar (kosongkan jika tidak diubah)</label>
                            <input type="file" name="gambar" id="gambar" class="form-control input-gambar" accept="image/*" data-preview="#previewGambar">
                            <div id="previewGambar">
                                <?php if (!empty($produk['gambar'])): ?>
                                    <img src="../uploads/<?= htmlspecialchars($produk['gambar']) ?>" class="thumb-admin mt-2" alt="Gambar saat ini">
                                <?php endif; ?>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning w-100">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
