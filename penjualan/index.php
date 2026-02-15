<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('penjualan');
require_once '../config/database.php';
$result = mysqli_query($connection, "SELECT * FROM `penjualan` ORDER BY id DESC");
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <main class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
                <div>
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Daftar Penjualan</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Kelola semua transaksi penjualan</p>
                </div>
                <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Penjualan</a>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">

            <?php if (mysqli_num_rows($result) > 0): ?>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:linear-gradient(90deg,#f3f4f6,#ffffff);">
                                <th style="padding:10px 12px;text-align:left;">ID</th>
                                <th style="padding:10px 12px;text-align:left;">No Faktur</th>
                                <th style="padding:10px 12px;text-align:left;">Tanggal</th>
                                <th style="padding:10px 12px;text-align:right;">Total</th>
                                <th style="padding:10px 12px;text-align:right;">Bayar</th>
                                <th style="padding:10px 12px;text-align:right;">Kembalian</th>
                                <th style="padding:10px 12px;text-align:left;">User</th>
                                <th style="padding:10px 12px;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr style="border-bottom:1px solid #eef2f7;">
                                    <td style="padding:10px 12px;"><?= $row['id'] ?></td>
                                    <td style="padding:10px 12px;"><?= htmlspecialchars($row['no_faktur']) ?></td>
                                    <td style="padding:10px 12px;"><?= htmlspecialchars(date('d-m-Y', strtotime($row['tanggal']))) ?></td>
                                    <td style="padding:10px 12px;text-align:right;"><?= number_format($row['total'],0,',','.') ?></td>
                                    <td style="padding:10px 12px;text-align:right;"><?= number_format($row['bayar'],0,',','.') ?></td>
                                    <td style="padding:10px 12px;text-align:right;"><?= number_format($row['kembalian'],0,',','.') ?></td>
                                    <td style="padding:10px 12px;"><?= htmlspecialchars($row['id_user']) ?></td>
                                    <td style="padding:10px 12px;text-align:center;display:flex;gap:6px;justify-content:center;">
                                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm"><i class="fa fa-eye"></i> Detail</a>
                                        <?php if (isset($row['total_bayar']) && $row['total_bayar'] == 0): ?>
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Edit</a>
                                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm delete-btn" data-id="<?= $row['id'] ?>" data-name="Penjualan <?= htmlspecialchars($row['kode_penjualan']) ?>"><i class="fa fa-trash"></i></a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding:40px;text-align:center;">
                    <div style="font-size:48px;color:#d1d5db;margin-bottom:16px;"><i class="fa fa-inbox"></i></div>
                    <h3 style="color:#374151;margin:0 0 8px 0;">Belum ada data penjualan</h3>
                    <p style="color:#94a3b8;margin:0 0 20px 0;">Mulai dengan menambahkan penjualan baru</p>
                    <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Penjualan</a>
                </div>
            <?php endif; ?>
            </div>

        </div>
    </main>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
