<?php
// Navbar dipakai oleh semua halaman di folder user/ dan admin/
// Variabel $tema sudah didefinisikan di halaman pemanggil
$halaman = basename($_SERVER['PHP_SELF']);
$isAdmin = ($_SESSION['role'] === 'admin');
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="../user/homepage.php">
            <img src="../img/logo.jpg" class="brand-logo" alt="Logo PetShop">
            PetShop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'homepage.php' ? 'active' : '' ?>" href="../user/homepage.php">Homepage</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'community.php' ? 'active' : '' ?>" href="../user/community.php">Komunitas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($halaman == 'katalog.php' || $halaman == 'beli.produk.php') ? 'active' : '' ?>" href="../user/katalog.php">Toko PetSmart</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $halaman == 'pesanan.php' ? 'active' : '' ?>" href="../user/pesanan.php">Pesanan Saya</a>
                </li>

                <?php if ($isAdmin): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Menu Admin
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../admin/dashboard.php">Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../admin/kelola.produk.php">Kelola Produk</a></li>
                        <li><a class="dropdown-item" href="../admin/kelola.kategori.php">Kelola Kategori</a></li>
                        <li><a class="dropdown-item" href="../admin/kelola.pesanan.php">Kelola Pesanan</a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="../user/profile.php" class="nav-link small d-flex align-items-center gap-2">
                    <?php if (!empty($_SESSION['foto'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($_SESSION['foto']) ?>" class="avatar avatar-sm avatar-img" alt="Foto profil">
                    <?php else: ?>
                        <span class="avatar avatar-sm"><?= htmlspecialchars(mb_substr($_SESSION['nama'] ?? $_SESSION['usn'], 0, 1)) ?></span>
                    <?php endif; ?>
                    Halo, <strong><?= htmlspecialchars($_SESSION['nama'] ?? $_SESSION['usn']) ?></strong>
                    <?php if ($isAdmin): ?><span class="badge text-bg-warning">Admin</span><?php endif; ?>
                </a>
                <button type="button" id="btnTema" class="btn btn-outline-secondary btn-sm btn-tema">
                    <?= $tema === 'dark' ? '☀️ Light' : '🌙 Dark' ?>
                </button>
                <a href="../logic/logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>
