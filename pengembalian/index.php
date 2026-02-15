<?php
session_start();
require_once '../config/database.php';
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('pengembalian');

$result = mysqli_query($connection, "
    SELECT p.*, t.kode_transaksi, pl.nama FROM pengembalian p
    LEFT JOIN transaksi t ON p.transaksi_id = t.id
    LEFT JOIN pelanggan pl ON t.pelanggan_id = pl.id
    ORDER BY p.id DESC
");

if (!$result) {
    die('Database Error: ' . mysqli_error($connection));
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
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Daftar Pengembalian</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Kelola pengembalian rental kamera dan lensa</p>
                </div>
                <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Input Pengembalian</a>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">

            <?php if (mysqli_num_rows($result) > 0): ?>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:linear-gradient(90deg,#f3f4f6,#ffffff);">
                                <th style="padding:10px 12px;text-align:left;">ID</th>
                                <th style="padding:10px 12px;text-align:left;">No Transaksi</th>
                                <th style="padding:10px 12px;text-align:left;">Pelanggan</th>
                                <th style="padding:10px 12px;text-align:left;">Tgl Dikembalikan</th>
                                <th style="padding:10px 12px;text-align:center;">Terlambat (hari)</th>
                                <th style="padding:10px 12px;text-align:right;">Denda</th>
                                <th style="padding:10px 12px;text-align:left;">Kondisi Barang</th>
                                <th style="padding:10px 12px;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr style="border-bottom:1px solid #eef2f7;">
                                    <td style="padding:10px 12px;"><?= $row['id'] ?></td>
                                    <td style="padding:10px 12px;"><span style="background:#e0e7ff;color:#4f46e5;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;"><?= htmlspecialchars($row['kode_transaksi']) ?></span></td>
                                    <td style="padding:10px 12px;font-weight:500;"><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                                    <td style="padding:10px 12px;"><?= date('d-m-Y', strtotime($row['tgl_dikembalikan'])) ?></td>
                                    <td style="padding:10px 12px;text-align:center;"><?= $row['terlambat'] ?? 0 ?></td>
                                    <td style="padding:10px 12px;text-align:right;font-weight:600;">Rp <?= number_format($row['denda'] ?? 0, 0, ',', '.') ?></td>
                                    <td style="padding:10px 12px;">
                                        <?php
                                            $badges = [
                                                'baik' => '<span style="background:#d1fae5;color:#059669;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Baik</span>',
                                                'rusak' => '<span style="background:#fee2e2;color:#dc2626;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Rusak</span>'
                                            ];
                                            echo $badges[$row['kondisi_barang']] ?? '-';
                                        ?>
                                    </td>
                                    <td style="padding:10px 12px;text-align:center;display:flex;gap:6px;justify-content:center;">
                                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm"><i class="fa fa-eye"></i> Detail</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding:40px;text-align:center;">
                    <div style="font-size:48px;color:#d1d5db;margin-bottom:16px;"><i class="fa fa-undo"></i></div>
                    <h3 style="color:#374151;margin:0 0 8px 0;">Belum ada pengembalian</h3>
                    <p style="color:#94a3b8;margin:0 0 20px 0;">Mulai dengan menginput pengembalian baru</p>
                    <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Input Pengembalian</a>
                </div>
            <?php endif; ?>
            </div>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
