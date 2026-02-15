<?php
session_start();
require_once '../config/database.php';
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('transaksi');

$result = mysqli_query($connection, "
    SELECT t.*, p.nama FROM transaksi t 
    LEFT JOIN pelanggan p ON t.pelanggan_id = p.id 
    ORDER BY t.id DESC
");
if ($result === false) {
    $db_error = mysqli_error($connection);
    showAlert('Query error: ' . $db_error, 'danger');
}
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <div class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
                <div>
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Daftar Rental</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Kelola semua transaksi rental kamera dan lensa</p>
                </div>
                <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Rental Baru</a>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">

            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:linear-gradient(90deg,#f3f4f6,#ffffff);">
                                <th style="padding:10px 12px;text-align:left;">ID</th>
                                <th style="padding:10px 12px;text-align:left;">No transaksi</th>
                                <th style="padding:10px 12px;text-align:left;">Pelanggan</th>
                                <th style="padding:10px 12px;text-align:left;">Tgl Sewa</th>
                                <th style="padding:10px 12px;text-align:left;">Tgl Kembali</th>
                                <th style="padding:10px 12px;text-align:right;">Total</th>
                                <th style="padding:10px 12px;text-align:center;">Status</th>
                                <th style="padding:10px 12px;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr style="border-bottom:1px solid #eef2f7;">
                                    <td style="padding:10px 12px;"><?= $row['id'] ?></td>
                                    <td style="padding:10px 12px;"><span style="background:#e0e7ff;color:#4f46e5;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;"><?= htmlspecialchars($row['kode_transaksi']) ?></span></td>
                                    <td style="padding:10px 12px;font-weight:500;"><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                                    <td style="padding:10px 12px;"><?= date('d-m-Y', strtotime($row['tgl_sewa'])) ?></td>
                                    <td style="padding:10px 12px;"><?= date('d-m-Y', strtotime($row['tgl_kembali'])) ?></td>
                                    <td style="padding:10px 12px;text-align:right;">Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                                    <td style="padding:10px 12px;text-align:center;">
                                        <?php
                                            $badges = [
                                                'disewa' => '<span style="background:#d1fae5;color:#059669;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Disewa</span>',
                                                'dikembalikan' => '<span style="background:#e0e7ff;color:#4f46e5;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Dikembalikan</span>'
                                            ];
                                            echo $badges[$row['status']] ?? $row['status'];
                                        ?>
                                    </td>
                                    <td style="padding:10px 12px;text-align:center;display:flex;gap:6px;justify-content:center;">
                                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm"><i class="fa fa-eye"></i> Detail</a>
                                        <?php if ($row['status'] == 'disewa'): ?>
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Edit</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding:40px;text-align:center;">
                    <div style="font-size:48px;color:#d1d5db;margin-bottom:16px;"><i class="fa fa-handshake"></i></div>
                    <h3 style="color:#374151;margin:0 0 8px 0;">Belum ada transaksi rental</h3>
                    <p style="color:#94a3b8;margin:0 0 20px 0;">Mulai dengan membuat rental baru</p>
                    <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Rental Baru</a>
                </div>
            <?php endif; ?>
            </div>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
