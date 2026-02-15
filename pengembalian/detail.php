<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('pengembalian');

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id === 0) {
    redirect('../pengembalian/index.php');
}

$pengembalian = mysqli_fetch_assoc(mysqli_query($connection, "
    SELECT p.*, t.kode_transaksi, t.tgl_sewa, t.tgl_kembali, t.total, pl.nama, pl.no_hp FROM pengembalian p
    LEFT JOIN transaksi t ON p.transaksi_id = t.id
    LEFT JOIN pelanggan pl ON t.pelanggan_id = pl.id
    WHERE p.id = $id
"));

if (!$pengembalian) {
    redirect('../pengembalian/index.php');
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
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Detail Pengembalian</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Informasi pengembalian #<?= htmlspecialchars($pengembalian['kode_transaksi']) ?></p>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
                <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
                    <h3 style="margin:0 0 16px 0;color:#0f172a;">Informasi Transaksi</h3>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">No Transaksi</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= htmlspecialchars($pengembalian['kode_transaksi']) ?></p>
                    </div>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Pelanggan</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= htmlspecialchars($pengembalian['nama']) ?></p>
                    </div>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Tgl Sewa</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= date('d-m-Y', strtotime($pengembalian['tgl_sewa'])) ?></p>
                    </div>
                    <div>
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Tgl Seharusnya Kembali</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= date('d-m-Y', strtotime($pengembalian['tgl_kembali'])) ?></p>
                    </div>
                </div>

                <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
                    <h3 style="margin:0 0 16px 0;color:#0f172a;">Informasi Pengembalian</h3>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Tgl Dikembalikan</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= date('d-m-Y', strtotime($pengembalian['tgl_dikembalikan'])) ?></p>
                    </div>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Terlambat</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= $pengembalian['terlambat'] ?> Hari</p>
                    </div>
                    <div>
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Kondisi Barang</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;">
                            <?php
                                $badges = [
                                    'baik' => '<span style="background:#d1fae5;color:#059669;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Baik</span>',
                                    'rusak' => '<span style="background:#fee2e2;color:#dc2626;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Rusak</span>'
                                ];
                                echo $badges[$pengembalian['kondisi_barang']] ?? '-';
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <div style="background:linear-gradient(135deg, #f59e0b 0%, #f97316 100%);border-radius:12px;padding:24px;color:#fff;margin-bottom:24px;box-shadow:0 4px 15px rgba(245,158,11,0.3);">
                <div>
                    <p style="margin:0 0 8px 0;opacity:0.9;font-size:14px;">Total Biaya Rental</p>
                    <h2 style="margin:0 0 16px 0;font-size:28px;font-weight:700;">Rp <?= number_format($pengembalian['total'], 0, ',', '.') ?></h2>
                    
                    <div style="border-top:1px solid rgba(255,255,255,0.3);padding-top:16px;margin-top:16px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                            <span>Denda Keterlambatan:</span>
                            <strong>Rp <?= number_format($pengembalian['denda'], 0, ',', '.') ?></strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:18px;font-weight:700;">
                            <span>Total Bayar:</span>
                            <strong>Rp <?= number_format($pengembalian['total'] + $pengembalian['denda'], 0, ',', '.') ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:12px;">
                <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
