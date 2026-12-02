<?php
session_start();

if (!isset($_SESSION['usn'])) {
    header("location: ../login.php?pesan=belumlogin");
    exit;
}

include '../config/connection.php';
$tema = (($_COOKIE['tema'] ?? '') === 'dark') ? 'dark' : 'light';

$userId = $_SESSION['id'];

$stmt = $connect->prepare("SELECT nama, username, email, alamat, no_hp, bio, foto_profil, role, created_at FROM users WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Ringkasan aktivitas user
$stmt = $connect->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(total_harga), 0) AS belanja FROM orders WHERE user_id = ? AND status <> 'dibatalkan'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$ringkasanOrder = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stmt = $connect->prepare("SELECT COUNT(*) AS total FROM posts WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalPost = $stmt->get_result()->fetch_assoc()['total'];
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
    <title>Profil - PetShop</title>
</head>
<body class="app-page <?= $tema === 'dark' ? 'dark-mode' : '' ?>">
    <?php include '../layout/navbar.php'; ?>

    <div class="container page-wrapper">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php
                if (isset($_GET['pesan'])) {
                    $p = $_GET['pesan'];
                    if ($p == 'editberhasil')  echo '<div class="alert alert-success">Profil berhasil diperbarui.</div>';
                    if ($p == 'passberhasil')  echo '<div class="alert alert-success">Password berhasil diganti.</div>';
                    if ($p == 'kosong')        echo '<div class="alert alert-danger">Nama, email, dan alamat wajib diisi.</div>';
                    if ($p == 'email')         echo '<div class="alert alert-danger">Format email tidak valid.</div>';
                    if ($p == 'nohp')          echo '<div class="alert alert-danger">No. HP hanya boleh angka (8-15 digit).</div>';
                    if ($p == 'bio')           echo '<div class="alert alert-danger">Bio maksimal 300 karakter.</div>';
                    if ($p == 'gambar')        echo '<div class="alert alert-danger">Foto harus JPG/PNG/GIF/WEBP dan maksimal 2 MB.</div>';
                    if ($p == 'passkosong')    echo '<div class="alert alert-danger">Password lama dan baru wajib diisi.</div>';
                    if ($p == 'pendek')        echo '<div class="alert alert-danger">Password baru minimal 6 karakter.</div>';
                    if ($p == 'bedapass')      echo '<div class="alert alert-danger">Konfirmasi password baru berbeda.</div>';
                    if ($p == 'passsalah')     echo '<div class="alert alert-danger">Password lama salah.</div>';
                }
                ?>

                <div class="card card-body mb-4">
                    <div class="profile-header">
                        <?php if (!empty($user['foto_profil'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($user['foto_profil']) ?>" class="avatar avatar-lg avatar-img" alt="Foto profil">
                        <?php else: ?>
                            <div class="avatar avatar-lg"><?= htmlspecialchars(mb_substr($user['nama'], 0, 1)) ?></div>
                        <?php endif; ?>
                        <div>
                            <h4 class="mb-0"><?= htmlspecialchars($user['nama']) ?></h4>
                            <div class="text-muted">@<?= htmlspecialchars($user['username']) ?>
                                <span class="badge text-bg-<?= $user['role'] === 'admin' ? 'warning' : 'secondary' ?>"><?= ucfirst($user['role']) ?></span>
                            </div>
                            <p class="post-body mt-2 mb-0"><?= !empty($user['bio']) ? htmlspecialchars($user['bio']) : '<span class="text-muted fst-italic">Belum ada bio.</span>' ?></p>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="stat-icon">📦</div>
                            <div>
                                <div class="small text-muted">Pesanan</div>
                                <h4><?= $ringkasanOrder['total'] ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="stat-icon">💰</div>
                            <div>
                                <div class="small text-muted">Total Belanja</div>
                                <h4>Rp <?= number_format($ringkasanOrder['belanja'], 0, ',', '.') ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card">
                            <div class="stat-icon">💬</div>
                            <div>
                                <div class="small text-muted">Postingan</div>
                                <h4><?= $totalPost ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-body mb-4">
                    <h5 class="mb-3">Data Akun</h5>
                    <table class="table mb-0">
                        <tr>
                            <th style="width: 180px;">Nama Lengkap</th>
                            <td><?= htmlspecialchars($user['nama']) ?></td>
                        </tr>
                        <tr>
                            <th>Username</th>
                            <td><?= htmlspecialchars($user['username']) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td><?= !empty($user['no_hp']) ? htmlspecialchars($user['no_hp']) : '-' ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><?= htmlspecialchars($user['alamat']) ?></td>
                        </tr>
                        <tr>
                            <th>Bergabung Sejak</th>
                            <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                        </tr>
                    </table>
                </div>

                <!-- FORM EDIT PROFIL -->
                <div class="card card-body mb-4">
                    <h5 class="mb-3">Edit Profil</h5>
                    <form action="../logic/profilController.php" method="POST" enctype="multipart/form-data" id="formProfil">
                        <div class="js-error mb-2"></div>
                        <input type="hidden" name="aksi" value="edit">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" name="nama" id="nama" class="form-control" maxlength="100" value="<?= htmlspecialchars($user['nama']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" id="email" class="form-control" maxlength="100" value="<?= htmlspecialchars($user['email']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label small fw-semibold">No. HP (opsional)</label>
                                <input type="text" name="no_hp" id="no_hp" class="form-control" maxlength="20" placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="foto_profil" class="form-label small fw-semibold">Foto Profil (maks 2 MB)</label>
                                <input type="file" name="foto_profil" id="foto_profil" class="form-control input-gambar" accept="image/*" data-preview="#previewFotoProfil">
                                <div id="previewFotoProfil"></div>
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label small fw-semibold">Alamat</label>
                                <textarea name="alamat" id="alamat" class="form-control" rows="2" required><?= htmlspecialchars($user['alamat']) ?></textarea>
                            </div>
                            <div class="col-12">
                                <label for="bio" class="form-label small fw-semibold">Bio (maks 300 karakter)</label>
                                <textarea name="bio" id="bio" class="form-control" rows="3" maxlength="300" placeholder="Ceritakan sedikit tentang kamu dan hewan peliharaanmu"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Simpan Profil</button>
                    </form>
                </div>

                <!-- FORM GANTI PASSWORD -->
                <div class="card card-body">
                    <h5 class="mb-3">Ganti Password</h5>
                    <form action="../logic/profilController.php" method="POST" id="formPassword">
                        <div class="js-error mb-2"></div>
                        <input type="hidden" name="aksi" value="password">

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="pass_lama" class="form-label small fw-semibold">Password Lama</label>
                                <input type="password" name="pass_lama" id="pass_lama" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="pass_baru" class="form-label small fw-semibold">Password Baru</label>
                                <input type="password" name="pass_baru" id="pass_baru" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="confirm" class="form-label small fw-semibold">Konfirmasi Password</label>
                                <input type="password" name="confirm" id="confirm" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning mt-3">Ganti Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="../script.js"></script>
</body>
</html>
