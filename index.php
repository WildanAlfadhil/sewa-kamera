<?php
session_start();
require_once 'config/database.php';
require_once 'lib/functions.php';
require_once 'lib/auth.php';

requireAuth();

// Get statistics
$query_kamera = mysqli_query($connection, "SELECT COUNT(*) as total FROM kamera");
$kamera_result = $query_kamera ? mysqli_fetch_assoc($query_kamera) : null;
$kamera_count = $kamera_result ? $kamera_result['total'] : 0;

$query_lensa = mysqli_query($connection, "SELECT COUNT(*) as total FROM lensa");
$lensa_result = $query_lensa ? mysqli_fetch_assoc($query_lensa) : null;
$lensa_count = $lensa_result ? $lensa_result['total'] : 0;

$query_transaksi = mysqli_query($connection, "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tgl_sewa) = CURDATE() AND status = 'disewa'");
$transaksi_count = mysqli_fetch_assoc($query_transaksi)['total'];

$query_rental = mysqli_query($connection, "SELECT COALESCE(SUM(total), 0) as total FROM transaksi WHERE DATE(tgl_sewa) = CURDATE()");
$rental_result = $query_rental ? mysqli_fetch_assoc($query_rental) : null;
$total_rental = $rental_result ? $rental_result['total'] : 0;
?>
<?php include 'views/default/header.php'; ?>
<div class="wrapper">
<?php include 'views/default/sidebar.php'; ?>

<div class="main">
    <?php include 'views/default/topnav.php'; ?>

    <div class="content">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
            <div>
                <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Dashboard</h2>
                <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Selamat datang di Sistem Rental Kamera</p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 24px;">
            <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 4px solid #3b82f6;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #94a3b8; font-size: 14px;">Total Kamera</p>
                        <h2 style="margin: 8px 0 0 0; font-size: 28px; font-weight: 700; color: #0f172a;"><?= $kamera_count ?></h2>
                    </div>
                    <div style="font-size: 40px; color: #e0e7ff;"><i class="fa fa-camera"></i></div>
                </div>
            </div>

            <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 4px solid #8b5cf6;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #94a3b8; font-size: 14px;">Total Lensa</p>
                        <h2 style="margin: 8px 0 0 0; font-size: 28px; font-weight: 700; color: #0f172a;"><?= $lensa_count ?></h2>
                    </div>
                    <div style="font-size: 40px; color: #e9d5ff;"><i class="fa fa-circle"></i></div>
                </div>
            </div>

            <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 4px solid #10b981;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #94a3b8; font-size: 14px;">Rental Hari Ini</p>
                        <h2 style="margin: 8px 0 0 0; font-size: 28px; font-weight: 700; color: #0f172a;"><?= $transaksi_today ?></h2>
                    </div>
                    <div style="font-size: 40px; color: #d1fae5;"><i class="fa fa-handshake"></i></div>
                </div>
            </div>

            <div style="background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 4px solid #f59e0b;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #94a3b8; font-size: 14px;">Pendapatan Hari Ini</p>
                        <h2 style="margin: 8px 0 0 0; font-size: 28px; font-weight: 700; color: #0f172a;">Rp <?= number_format($total_rental, 0, ',', '.') ?></h2>
                    </div>
                    <div style="font-size: 40px; color: #fef3c7;"><i class="fa fa-money-bill"></i></div>
                </div>
            </div>
        </div>

        <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
            <h3 style="margin-top: 0; color: #0f172a;">Informasi Sistem</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <p style="margin: 0 0 8px 0; color: #94a3b8;"><strong>Username:</strong></p>
                    <p style="margin: 0; color: #0f172a;"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></p>
                </div>
                <div>
                    <p style="margin: 0 0 8px 0; color: #94a3b8;"><strong>Role:</strong></p>
                    <p style="margin: 0; color: #0f172a;"><?php echo htmlspecialchars($_SESSION['role'] ?? 'Administrator'); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php include 'views/default/footer.php'; ?>
