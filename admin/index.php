<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // atur nilai menjadi 1 jika di publish ke real public server
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/auth.php';
require_once '../lib/functions.php';
requireAuth();
if (getUserRole() !== 'admin') {
redirect('../login.php');
}
require_once '../config/database.php';

// Fetch dashboard data - using rental tables instead of old tables
$query_today = mysqli_query($connection, "SELECT COUNT(*) as count FROM transaksi WHERE DATE(tgl_sewa) = CURDATE()");
$total_orders_today = $query_today ? mysqli_fetch_assoc($query_today)['count'] : 0;

$query_revenue_today = mysqli_query($connection, "SELECT COALESCE(SUM(total), 0) as sum FROM transaksi WHERE DATE(tgl_sewa) = CURDATE()");
$revenue_today = $query_revenue_today ? mysqli_fetch_assoc($query_revenue_today)['sum'] : 0;

$query_month = mysqli_query($connection, "SELECT COUNT(*) as count FROM transaksi WHERE YEAR(tgl_sewa) = YEAR(CURDATE()) AND MONTH(tgl_sewa) = MONTH(CURDATE())");
$total_orders_month = $query_month ? mysqli_fetch_assoc($query_month)['count'] : 0;

$query_revenue_month = mysqli_query($connection, "SELECT COALESCE(SUM(total), 0) as sum FROM transaksi WHERE YEAR(tgl_sewa) = YEAR(CURDATE()) AND MONTH(tgl_sewa) = MONTH(CURDATE())");
$revenue_month = $query_revenue_month ? mysqli_fetch_assoc($query_revenue_month)['sum'] : 0;

$query_stock = mysqli_query($connection, "SELECT COALESCE(SUM(stok), 0) as count FROM kamera WHERE stok > 0");
$total_stock = $query_stock ? mysqli_fetch_assoc($query_stock)['count'] : 0;

$query_stock_lensa = mysqli_query($connection, "SELECT COALESCE(SUM(stok), 0) as count FROM lensa WHERE stok > 0");
$stock_lensa = $query_stock_lensa ? mysqli_fetch_assoc($query_stock_lensa)['count'] : 0;
$total_stock += $stock_lensa;
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <main class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">
            <!-- Dashboard Header -->
            <div style="margin-bottom: 2rem;">
                <h1 style="font-size: 2rem; font-weight: 700; color: #e8eef8; margin-bottom: 0.5rem;">Welcome, <?php echo ucfirst($_SESSION['role']); ?>!</h1>
                <p style="color: #a0aec0; font-size: 1rem;">You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
            </div>

            <!-- Dashboard Grid -->
            <div class="dashboard-grid" style="margin-bottom: 2rem;">
                <div class="dashboard-card">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <p style="color: #a0aec0; font-size: 0.875rem; margin: 0;">Penyewaan Hari Ini</p>
                            <h3 style="font-size: 1.75rem; font-weight: 700; color: #0ea5e9; margin: 0.5rem 0 0;"><?= number_format($total_orders_today) ?></h3>
                        </div>
                        <i class="fa fa-shopping-cart" style="font-size: 2.5rem; color: #0ea5e9; opacity: 0.2;"></i>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <p style="color: #a0aec0; font-size: 0.875rem; margin: 0;">Revenue Hari Ini</p>
                            <h3 style="font-size: 1.75rem; font-weight: 700; color: #14b8a6; margin: 0.5rem 0 0;">Rp <?= number_format($revenue_today, 0, ',', '.') ?></h3>
                        </div>
                        <i class="fa fa-chart-bar" style="font-size: 2.5rem; color: #14b8a6; opacity: 0.2;"></i>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <p style="color: #a0aec0; font-size: 0.875rem; margin: 0;">Penyewaan Bulan Ini</p>
                            <h3 style="font-size: 1.75rem; font-weight: 700; color: #f59e0b; margin: 0.5rem 0 0;"><?= number_format($total_orders_month) ?></h3>
                        </div>
                        <i class="fa fa-calendar" style="font-size: 2.5rem; color: #f59e0b; opacity: 0.2;"></i>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <p style="color: #a0aec0; font-size: 0.875rem; margin: 0;">Revenue Bulan Ini</p>
                            <h3 style="font-size: 1.75rem; font-weight: 700; color: #ef4444; margin: 0.5rem 0 0;">Rp <?= number_format($revenue_month, 0, ',', '.') ?></h3>
                        </div>
                        <i class="fa fa-money-bill" style="font-size: 2.5rem; color: #ef4444; opacity: 0.2;"></i>
                    </div>
                </div>
                <div class="dashboard-card">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <p style="color: #a0aec0; font-size: 0.875rem; margin: 0;">Total Stok</p>
                            <h3 style="font-size: 1.75rem; font-weight: 700; color: #8b5cf6; margin: 0.5rem 0 0;"><?= number_format($total_stock) ?></h3>
                        </div>
                        <i class="fa fa-boxes" style="font-size: 2.5rem; color: #8b5cf6; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
                        <i class="fa fa-boxes" style="font-size: 2.5rem; color: #f59e0b; opacity: 0.2;"></i>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 2rem;">
                <a href="<?= BASE_URL ?>/onderdil/index.php" class="btn" style="background: linear-gradient(135deg, #0ea5e9, #06b6d4); color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; transition: 0.2s;">
                    <i class="fa fa-plus"></i> Manage Onderdil
                </a>
                <a href="<?= BASE_URL ?>/logout.php" class="btn" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; transition: 0.2s;">
                    <i class="fa fa-sign-out"></i> Logout
                </a>
            </div>
        </div>
    </main>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
