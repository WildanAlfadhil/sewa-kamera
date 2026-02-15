<div class="sidebar">
    <!-- Header -->
    <div class="sidebar-header">
        <div class="logo-wrapper">
            <img src="<?= base_url('assets/image/logo1.png') ?>" alt="Logo" style="width:100%;max-width:180px;height:auto;border-radius:8px;">
        </div>
        <p class="tagline">Sistem Rental Kamera</p>
    </div>

    <!-- Profile -->
    <div class="sidebar-profile">
        <img src="https://picsum.photos/seed/user/80/80.jpg" alt="User Avatar">
        <div class="profile-meta">
            <div class="profile-name"><?php echo $_SESSION['username'] ?? 'Admin'; ?></div>
            <div class="profile-role">Administrator</div>
        </div>
    </div>

    <!-- Menu -->
    <ul class="menu">
        <!-- Menu Utama -->
        <li class="menu-section">
            <span class="menu-title">MENU UTAMA</span>
            <ul class="submenu">
                <li><a href="<?= BASE_URL ?>/admin/index.php" class="menu-link active"><i class="fa fa-home"></i><span>Dashboard</span></a></li>
            </ul>
        </li>

        <!-- Master Data -->
        <li class="menu-section">
            <span class="menu-title">MASTER DATA</span>
            <ul class="submenu">
                <li><a href="<?= BASE_URL ?>/kamera/index.php" class="menu-link"><i class="fa fa-camera"></i><span>Kamera</span></a></li>
                <li><a href="<?= BASE_URL ?>/lensa/index.php" class="menu-link"><i class="fa fa-circle"></i><span>Lensa</span></a></li>
                <li><a href="<?= BASE_URL ?>/kategori/index.php" class="menu-link"><i class="fa fa-list"></i><span>Kategori</span></a></li>
                <li><a href="<?= BASE_URL ?>/pelanggan/index.php" class="menu-link"><i class="fa fa-users"></i><span>Pelanggan</span></a></li>
            </ul>
        </li>

        <!-- Transaksi -->
        <li class="menu-section">
            <span class="menu-title">TRANSAKSI</span>
            <ul class="submenu">
                <li><a href="<?= BASE_URL ?>/transaksi/index.php" class="menu-link"><i class="fa fa-handshake"></i><span>Rental Baru</span></a></li>
                <li><a href="<?= BASE_URL ?>/pengembalian/index.php" class="menu-link"><i class="fa fa-undo"></i><span>Pengembalian</span></a></li>
            </ul>
        </li>

        <!-- Laporan -->
        <li class="menu-section">
            <span class="menu-title">LAPORAN</span>
            <ul class="submenu">
                <li><a href="<?= BASE_URL ?>/laporan.php" class="menu-link"><i class="fa fa-chart-line"></i><span>Laporan Penjualan</span></a></li>
            </ul>
        </li>
    </ul>

    <!-- Footer Menu -->
    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>/logout.php" class="menu-link logout-btn">
            <i class="fa fa-sign-out-alt"></i><span>Logout</span>
        </a>
    </div>
</div>
