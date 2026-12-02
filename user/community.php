<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

include '../config/connection.php';
$tema = (($_COOKIE['tema'] ?? '') === 'dark') ? 'dark' : 'light';

$cari     = trim($_GET['cari'] ?? '');
$tanggal  = trim($_GET['tanggal'] ?? '');
$likeCari = '%' . $cari . '%';

// Validasi format tanggal (YYYY-MM-DD) agar aman dipakai di query
if ($tanggal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $tanggal = '';
}

// Feed linimasa: INNER JOIN posts & users + pencarian kata kunci / tanggal
$stmt = $connect->prepare("SELECT po.post_id, po.user_id, po.judul, po.isi, po.foto, po.created_at, u.nama, u.username, u.foto_profil
                           FROM posts po
                           INNER JOIN users u ON po.user_id = u.user_id
                           WHERE (? = '' OR po.judul LIKE ? OR po.isi LIKE ?)
                             AND (? = '' OR DATE(po.created_at) = ?)
                           ORDER BY po.created_at DESC");
$stmt->bind_param("sssss", $cari, $likeCari, $likeCari, $tanggal, $tanggal);
$stmt->execute();
$posts = $stmt->get_result();

// Statement komentar disiapkan sekali, dipakai berulang di setiap post
$stmtKomentar = $connect->prepare("SELECT c.comment_id, c.user_id, c.isi_komentar, c.created_at, c.updated_at, u.nama, u.foto_profil
                                   FROM comments c
                                   INNER JOIN users u ON c.user_id = u.user_id
                                   WHERE c.post_id = ?
                                   ORDER BY c.created_at ASC");
?>

<!DOCTYPE html>
<html lang="id" data-bs-theme="<?= $tema ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style.css">
    <link rel="icon" href="../img/logo.jpg">
    <title>Komunitas - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="page-title">
                    <h3>💬 Komunitas Pecinta Hewan</h3>
                </div>

                <?php
                if (isset($_GET['pesan'])) {
                    $p = $_GET['pesan'];
                    if ($p == 'postberhasil')     echo '<div class="alert alert-success">Postingan berhasil dibagikan.</div>';
                    if ($p == 'kosong')           echo '<div class="alert alert-danger">Judul dan isi postingan wajib diisi.</div>';
                    if ($p == 'gambar')           echo '<div class="alert alert-danger">Foto harus JPG/PNG/GIF/WEBP dan maksimal 2 MB.</div>';
                    if ($p == 'hapusberhasil')    echo '<div class="alert alert-success">Postingan berhasil dihapus.</div>';
                    if ($p == 'tidakberhak')      echo '<div class="alert alert-danger">Anda tidak berhak melakukan aksi ini.</div>';
                    if ($p == 'komentarkosong')   echo '<div class="alert alert-danger">Komentar tidak boleh kosong.</div>';
                    if ($p == 'komentaredit')     echo '<div class="alert alert-success">Komentar berhasil diperbarui.</div>';
                    if ($p == 'komentarhapus')    echo '<div class="alert alert-success">Komentar berhasil dihapus.</div>';
                }
                ?>

                <!-- FORM BUAT POSTINGAN -->
                <div class="card card-body mb-4">
                    <h5 class="mb-3">Buat Postingan Baru</h5>
                    <form action="../logic/postController.php" method="POST" enctype="multipart/form-data" id="formPost">
                        <div class="js-error mb-2"></div>
                        <div class="mb-3">
                            <input type="text" name="judul" id="judul" class="form-control" placeholder="Judul postingan" maxlength="150" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="isi" id="isi" class="form-control" rows="3" placeholder="Apa yang ingin kamu bagikan tentang hewan peliharaanmu?" required></textarea>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <div>
                                <label for="foto" class="form-label small mb-1">Foto (opsional, maks 2 MB)</label>
                                <input type="file" name="foto" id="foto" class="form-control form-control-sm input-gambar" accept="image/*" data-preview="#previewFoto">
                                <div id="previewFoto"></div>
                            </div>
                            <button type="submit" class="btn btn-primary px-4">Posting</button>
                        </div>
                    </form>
                </div>

                <!-- FORM PENCARIAN -->
                <form action="community.php" method="GET" class="card card-body mb-4">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label for="cari" class="form-label small fw-semibold">Kata Kunci</label>
                            <input type="text" name="cari" id="cari" class="form-control" placeholder="Cari judul atau isi" value="<?= htmlspecialchars($cari) ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="tanggal" class="form-label small fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= htmlspecialchars($tanggal) ?>">
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                            <a href="community.php" class="btn btn-outline-secondary w-100">Reset</a>
                        </div>
                    </div>
                </form>

                <!-- FEED LINIMASA -->
                <?php if ($posts->num_rows > 0): ?>
                    <?php while ($post = $posts->fetch_assoc()): ?>
                    <div class="card card-body mb-4" id="post-<?= $post['post_id'] ?>">
                        <div class="post-header">
                            <?php if (!empty($post['foto_profil'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($post['foto_profil']) ?>" class="avatar avatar-img" alt="Foto <?= htmlspecialchars($post['nama']) ?>">
                            <?php else: ?>
                                <div class="avatar"><?= htmlspecialchars(mb_substr($post['nama'], 0, 1)) ?></div>
                            <?php endif; ?>
                            <div class="flex-grow-1">
                                <div class="fw-semibold"><?= htmlspecialchars($post['nama']) ?></div>
                                <div class="small text-muted">@<?= htmlspecialchars($post['username']) ?> · <?= date('d M Y H:i', strtotime($post['created_at'])) ?></div>
                            </div>

                            <?php if ($post['user_id'] == $_SESSION['id'] || $_SESSION['role'] === 'admin'): ?>
                            <form action="../logic/postController.php" method="POST" class="form-hapus" data-konfirmasi="Hapus postingan ini beserta semua komentarnya?">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="post_id" value="<?= $post['post_id'] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                            <?php endif; ?>
                        </div>

                        <h5><?= htmlspecialchars($post['judul']) ?></h5>
                        <p class="post-body"><?= htmlspecialchars($post['isi']) ?></p>

                        <?php if (!empty($post['foto'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($post['foto']) ?>" class="post-img" alt="Foto postingan">
                        <?php endif; ?>

                        <!-- KOMENTAR -->
                        <div class="comment-list">
                            <?php
                            $stmtKomentar->bind_param("i", $post['post_id']);
                            $stmtKomentar->execute();
                            $komentar = $stmtKomentar->get_result();
                            ?>
                            <p class="small text-muted mb-2"><?= $komentar->num_rows ?> komentar</p>

                            <?php while ($kom = $komentar->fetch_assoc()): ?>
                            <div class="comment-item">
                                <?php if (!empty($kom['foto_profil'])): ?>
                                    <img src="../uploads/<?= htmlspecialchars($kom['foto_profil']) ?>" class="avatar avatar-sm avatar-img" alt="Foto <?= htmlspecialchars($kom['nama']) ?>">
                                <?php else: ?>
                                    <div class="avatar avatar-sm"><?= htmlspecialchars(mb_substr($kom['nama'], 0, 1)) ?></div>
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <div class="comment-bubble">
                                        <div class="small fw-semibold"><?= htmlspecialchars($kom['nama']) ?>
                                            <span class="text-muted fw-normal">· <?= date('d M H:i', strtotime($kom['created_at'])) ?><?= $kom['updated_at'] !== null ? ' · diedit' : '' ?></span>
                                        </div>
                                        <div class="small post-body"><?= htmlspecialchars($kom['isi_komentar']) ?></div>
                                    </div>

                                    <!-- AKSI KOMENTAR: edit (pemilik), hapus (pemilik / admin) -->
                                    <div class="comment-actions">
                                        <?php if ($kom['user_id'] == $_SESSION['id']): ?>
                                            <button type="button" class="btn btn-link btn-sm p-0" data-bs-toggle="collapse" data-bs-target="#edit-komentar-<?= $kom['comment_id'] ?>">Edit</button>
                                        <?php endif; ?>

                                        <?php if ($kom['user_id'] == $_SESSION['id'] || $_SESSION['role'] === 'admin'): ?>
                                        <form action="../logic/komentarController.php" method="POST" class="form-hapus" data-konfirmasi="Hapus komentar ini?">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="comment_id" value="<?= $kom['comment_id'] ?>">
                                            <button type="submit" class="btn btn-link btn-sm p-0 text-danger">Hapus</button>
                                        </form>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($kom['user_id'] == $_SESSION['id']): ?>
                                    <div class="collapse" id="edit-komentar-<?= $kom['comment_id'] ?>">
                                        <form action="../logic/komentarController.php" method="POST" class="form-komentar mt-1">
                                            <input type="hidden" name="aksi" value="edit">
                                            <input type="hidden" name="comment_id" value="<?= $kom['comment_id'] ?>">
                                            <input type="text" name="isi_komentar" class="form-control form-control-sm" value="<?= htmlspecialchars($kom['isi_komentar']) ?>">
                                            <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                                        </form>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endwhile; ?>

                            <form action="../logic/komentarController.php" method="POST" class="form-komentar mt-2">
                                <input type="hidden" name="aksi" value="tambah">
                                <input type="hidden" name="post_id" value="<?= $post['post_id'] ?>">
                                <input type="text" name="isi_komentar" class="form-control form-control-sm" placeholder="Tulis komentar...">
                                <button type="submit" class="btn btn-primary btn-sm">Kirim</button>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info">Belum ada postingan<?= ($cari !== '' || $tanggal !== '') ? ' yang cocok dengan pencarian' : '' ?>.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
