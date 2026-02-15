<?php
session_start();
require_once '../config/database.php';
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('kamera');

$result = mysqli_query($connection, "SELECT k.*, ka.nama_kategori FROM kamera k LEFT JOIN kategori ka ON k.kategori_id = ka.id ORDER BY k.id DESC");
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <div class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
                <div>
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Daftar Kamera</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Kelola semua data kamera yang tersedia</p>
                </div>
                <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Kamera</a>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">

            <?php if (mysqli_num_rows($result) > 0): ?>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:linear-gradient(90deg,#f3f4f6,#ffffff);">
                                <th style="padding:10px 12px;text-align:left;">ID</th>
                                <th style="padding:10px 12px;text-align:left;">Kode Kamera</th>
                                <th style="padding:10px 12px;text-align:left;">Nama Kamera</th>
                                <th style="padding:10px 12px;text-align:left;">Merk</th>
                                <th style="padding:10px 12px;text-align:left;">Kategori</th>
                                <th style="padding:10px 12px;text-align:center;">Stok</th>
                                <th style="padding:10px 12px;text-align:right;">Harga Sewa</th>
                                <th style="padding:10px 12px;text-align:center;">Kondisi</th>
                                <th style="padding:10px 12px;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr style="border-bottom:1px solid #eef2f7;">
                                    <td style="padding:10px 12px;"><?= $row['id'] ?></td>
                                    <td style="padding:10px 12px;"><span style="background:#e0e7ff;color:#4f46e5;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;"><?= htmlspecialchars($row['kode_kamera']) ?></span></td>
                                    <td style="padding:10px 12px;font-weight:500;"><?= htmlspecialchars($row['nama_kamera']) ?></td>
                                    <td style="padding:10px 12px;"><?= htmlspecialchars($row['merk']) ?></td>
                                    <td style="padding:10px 12px;"><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                                    <td style="padding:10px 12px;text-align:center;"><span style="background:#d1fae5;color:#059669;padding:4px 8px;border-radius:4px;font-weight:600;"><?= $row['stok'] ?></span></td>
                                    <td style="padding:10px 12px;text-align:right;">Rp <?= number_format($row['harga_sewa'], 0, ',', '.') ?></td>
                                    <td style="padding:10px 12px;text-align:center;">
                                        <?php
                                            $badges = [
                                                'baik' => '<span style="background:#d1fae5;color:#059669;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Baik</span>',
                                                'rusak' => '<span style="background:#fee2e2;color:#dc2626;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Rusak</span>',
                                                'maintenance' => '<span style="background:#fef3c7;color:#d97706;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Maintenance</span>'
                                            ];
                                            echo $badges[$row['kondisi']] ?? $row['kondisi'];
                                        ?>
                                    </td>
                                    <td style="padding:10px 12px;text-align:center;display:flex;gap:6px;justify-content:center;">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Edit</a>
                                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm delete-btn" data-id="<?= $row['id'] ?>" data-name="Kamera <?= htmlspecialchars($row['nama_kamera']) ?>"><i class="fa fa-trash"></i> Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding:40px;text-align:center;">
                    <div style="font-size:48px;color:#d1d5db;margin-bottom:16px;"><i class="fa fa-camera"></i></div>
                    <h3 style="color:#374151;margin:0 0 8px 0;">Belum ada data kamera</h3>
                    <p style="color:#94a3b8;margin:0 0 20px 0;">Mulai dengan menambahkan kamera baru</p>
                    <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Kamera</a>
                </div>
            <?php endif; ?>
            </div>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
