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

// Mode edit: isi form dengan data kategori yang dipilih
$editId   = (int) ($_GET['edit'] ?? 0);
$editData = null;

if ($editId > 0) {
    $stmt = $connect->prepare("SELECT category_id, nama_kategori FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Daftar kategori + jumlah produk di tiap kategori
$sql = "SELECT c.category_id, c.nama_kategori, COUNT(p.product_id) AS jumlah_produk
        FROM categories c
        LEFT JOIN products p ON c.category_id = p.category_id
        GROUP BY c.category_id, c.nama_kategori
        ORDER BY c.nama_kategori ASC";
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
    <title>Kelola Kategori - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="page-title">
            <h3>🏷️ Kelola Kategori</h3>
        </div>

        <?php
        if (isset($_GET['pesan'])) {
            $p = $_GET['pesan'];
            if ($p == 'tambahberhasil') echo '<div class="alert alert-success">Kategori berhasil ditambahkan.</div>';
            if ($p == 'editberhasil')   echo '<div class="alert alert-success">Kategori berhasil diperbarui.</div>';
            if ($p == 'hapusberhasil')  echo '<div class="alert alert-success">Kategori berhasil dihapus.</div>';
            if ($p == 'kosong')         echo '<div class="alert alert-danger">Nama kategori wajib diisi.</div>';
            if ($p == 'duplikat')       echo '<div class="alert alert-danger">Nama kategori sudah ada.</div>';
            if ($p == 'adaproduk')      echo '<div class="alert alert-danger">Kategori tidak bisa dihapus karena masih memiliki produk.</div>';
        }
        ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card card-body">
                    <h5 class="mb-3"><?= $editData ? 'Edit Kategori' : 'Tambah Kategori' ?></h5>
                    <form action="../logic/kategoriController.php" method="POST" id="formKategori">
                        <div class="js-error mb-2"></div>
                        <input type="hidden" name="aksi" value="<?= $editData ? 'edit' : 'tambah' ?>">
                        <?php if ($editData): ?>
                            <input type="hidden" name="category_id" value="<?= $editData['category_id'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori</label>
                            <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" maxlength="100"
                                value="<?= htmlspecialchars($editData['nama_kategori'] ?? '') ?>" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-<?= $editData ? 'warning' : 'primary' ?> w-100">
                                <?= $editData ? 'Simpan Perubahan' : 'Tambah' ?>
                            </button>
                            <?php if ($editData): ?>
                                <a href="kelola.kategori.php" class="btn btn-outline-secondary w-100">Batal</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Jumlah Produk</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php $no = 1; ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                        <td><?= $row['jumlah_produk'] ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="kelola.kategori.php?edit=<?= $row['category_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <form action="../logic/kategoriController.php" method="POST" class="form-hapus" data-konfirmasi="Hapus kategori <?= htmlspecialchars($row['nama_kategori']) ?>?">
                                                    <input type="hidden" name="aksi" value="hapus">
                                                    <input type="hidden" name="category_id" value="<?= $row['category_id'] ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
