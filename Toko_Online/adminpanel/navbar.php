<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$activeDashboard = $currentPage === 'index.php' ? 'active' : '';
$activeKategori = in_array($currentPage, ['kategori.php', 'kategori-tambah.php', 'kategori-edit.php', 'kategori-hapus.php'], true) ? 'active' : '';
$activeProduk = $currentPage === 'produk.php' ? 'active' : '';
$activePesanan = $currentPage === 'pesanan.php' ? 'active' : '';
$activePelanggan = $currentPage === 'pelanggan.php' ? 'active' : '';
$activeReview = $currentPage === 'review.php' ? 'active' : '';
$activePengaturan = $currentPage === 'pengaturan.php' ? 'active' : '';
?>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container-fluid px-4">

        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-spa me-2"></i>
            SkinCare Admin
        </a>

        <!-- Toggle Mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link <?= $activeDashboard; ?>" href="index.php">
                        <i class="fas fa-chart-line me-1"></i>
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activeKategori; ?>" href="kategori.php">
                        <i class="fas fa-tags me-1"></i>
                        Kategori
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activeProduk; ?>" href="produk.php">
                        <i class="fas fa-box me-1"></i>
                        Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePesanan; ?>" href="pesanan.php">
                        <i class="fas fa-shopping-cart me-1"></i>
                        Pesanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePelanggan; ?>" href="pelanggan.php">
                        <i class="fas fa-users me-1"></i>
                        Pelanggan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activeReview; ?>" href="review.php">
                        <i class="fas fa-star me-1"></i>
                        Review
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $activePengaturan; ?>" href="pengaturan.php">
                        <i class="fas fa-cogs me-1"></i>
                        Pengaturan
                    </a>
                </li>

            </ul>

            <!-- Search -->
            <form class="d-flex me-4" method="get" action="produk.php">
                <input class="form-control search-box"
                       type="search"
                       name="q"
                       value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                       placeholder="Cari produk..."
                       aria-label="Search">

                <button type="submit" class="btn btn-light ms-2">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <!-- User -->
            <div class="dropdown">

                <button class="btn btn-user dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown">

                    <i class="fas fa-user-circle me-2"></i>
                    <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>

                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>
                        <a class="dropdown-item" href="profile.php">
                            <i class="fas fa-user me-2"></i>
                            Profil
                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            Logout
                        </a>
                    </li>

                </ul>

            </div>

        </div>
    </div>
</nav>