<?php
session_start();
require_once '../config/database.php';
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('pelanggan');

$result = mysqli_query($connection, "SELECT * FROM pelanggan ORDER BY id DESC");
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <div class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
                <div>
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Daftar Pelanggan</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Kelola data pelanggan rental kamera</p>
                </div>
                <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Pelanggan</a>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">

            <?php if (mysqli_num_rows($result) > 0): ?>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                                <tr style="background:linear-gradient(90deg,#f3f4f6,#ffffff);">
                                <th style="padding:10px 12px;text-align:left;">ID</th>
                                <th style="padding:10px 12px;text-align:left;">Nama</th>
                                <th style="padding:10px 12px;text-align:left;">No HP</th>
                                <th style="padding:10px 12px;text-align:left;">Alamat</th>
                                <th style="padding:10px 12px;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr style="border-bottom:1px solid #eef2f7;">
                                    <td style="padding:10px 12px;"><?= $row['id'] ?></td>
                                    <td style="padding:10px 12px;font-weight:500;"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td style="padding:10px 12px;"><?= htmlspecialchars($row['no_hp']) ?></td>
                                    <td style="padding:10px 12px;font-size:12px;"><?= htmlspecialchars(substr($row['alamat'], 0, 40)) ?></td>
                                    <td style="padding:10px 12px;text-align:center;display:flex;gap:6px;justify-content:center;">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Edit</a>
                                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm delete-btn" data-id="<?= $row['id'] ?>" data-name="Pelanggan <?= htmlspecialchars($row['nama']) ?>"><i class="fa fa-trash"></i> Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="padding:40px;text-align:center;">
                    <div style="font-size:48px;color:#d1d5db;margin-bottom:16px;"><i class="fa fa-users"></i></div>
                    <h3 style="color:#374151;margin:0 0 8px 0;">Belum ada data pelanggan</h3>
                    <p style="color:#94a3b8;margin:0 0 20px 0;">Mulai dengan menambahkan pelanggan baru</p>
                    <a href="add.php" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Pelanggan</a>
                </div>
            <?php endif; ?>
            </div>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
