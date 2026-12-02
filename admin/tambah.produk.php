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
    <title>Tambah Produk - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="page-title">
                    <h3>➕ Tambah Produk</h3>
                    <a href="kelola.produk.php" class="btn btn-outline-secondary btn-sm">Kembali</a>
                </div>

                <?php
                if (isset($_GET['pesan'])) {
                    $p = $_GET['pesan'];
                    if ($p == 'kosong') echo '<div class="alert alert-danger">Semua kolom wajib diisi dengan benar.</div>';
                    if ($p == 'gambar') echo '<div class="alert alert-danger">Gambar harus JPG/PNG/GIF/WEBP dan maksimal 2 MB.</div>';
                }
                ?>

                <?php if ($daftarKategori->num_rows === 0): ?>
                    <div class="alert alert-warning">Belum ada kategori. <a href="kelola.kategori.php">Tambah kategori</a> terlebih dahulu.</div>
                <?php endif; ?>

                <div class="card card-body">
                    <form action="../logic/produkController.php" method="POST" enctype="multipart/form-data" id="formProduk">
                        <div class="js-error mb-2"></div>
                        <input type="hidden" name="aksi" value="tambah">

                        <div class="mb-3">
                            <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                            <input type="text" name="nama_produk" id="nama_produk" class="form-control" maxlength="150" required>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-semibold">Kategori</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php while ($kat = $daftarKategori->fetch_assoc()): ?>
                                    <option value="<?= $kat['category_id'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                                <input type="number" name="harga" id="harga" class="form-control" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="stok" class="form-label fw-semibold">Stok</label>
                                <input type="number" name="stok" id="stok" class="form-control" min="0" value="0" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="form-label fw-semibold">Gambar Produk (opsional, maks 2 MB)</label>
                            <input type="file" name="gambar" id="gambar" class="form-control input-gambar" accept="image/*" data-preview="#previewGambar">
                            <div id="previewGambar"></div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Produk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
