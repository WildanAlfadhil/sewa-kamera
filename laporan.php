<?php
session_start();
require_once 'lib/functions.php';
require_once 'lib/auth.php';
require_once 'config/database.php';

requireAuth();

// Get filter parameters
$bulan = (int)($_GET['bulan'] ?? date('m'));
$tahun = (int)($_GET['tahun'] ?? date('Y'));
$status = sanitize($_GET['status'] ?? 'all');

// Build query
$where = "WHERE MONTH(t.tgl_sewa) = $bulan AND YEAR(t.tgl_sewa) = $tahun";
if ($status !== 'all') {
    $where .= " AND t.status = '$status'";
}

$query = "
    SELECT t.*, p.nama, COUNT(dt.id) as jumlah_item, SUM(dt.subtotal) as total_item
    FROM transaksi t
    LEFT JOIN pelanggan p ON t.pelanggan_id = p.id
    LEFT JOIN detail_transaksi dt ON t.id = dt.transaksi_id
    $where
    GROUP BY t.id
    ORDER BY t.tgl_sewa DESC
";

$result = mysqli_query($connection, $query);
$rows = [];
$total_revenue = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
    $total_revenue += $row['total'];
}

// Summary stats
$query_summary = "
    SELECT 
        COUNT(*) as total_transaksi,
        COUNT(CASE WHEN status='disewa' THEN 1 END) as active_rentals,
        COUNT(CASE WHEN status='dikembalikan' THEN 1 END) as completed_rentals,
        SUM(total) as total_revenue
    FROM transaksi t
    $where
";

$summary = mysqli_fetch_assoc(mysqli_query($connection, $query_summary));
?>

<?php include 'views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include 'views/'.$THEME.'/sidebar.php'; ?>
    <div class="main">
        <?php include 'views/'.$THEME.'/topnav.php'; ?>
        
        <div class="content">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
                <div>
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Laporan Penjualan</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Data rental kamera per bulan</p>
                </div>
            </div>

            <!-- FILTER -->
            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);margin-bottom:20px;">
                <form method="GET" style="display:flex;gap:12px;align-items:flex-end;">
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;">Bulan</label>
                        <select name="bulan" style="padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;">
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?= $m ?>" <?= $m == $bulan ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;">Tahun</label>
                        <select name="tahun" style="padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;">
                            <?php for ($y = 2024; $y <= 2030; $y++): ?>
                                <option value="<?= $y ?>" <?= $y == $tahun ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;">Status</label>
                        <select name="status" style="padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;">
                            <option value="all">Semua</option>
                            <option value="disewa" <?= $status === 'disewa' ? 'selected' : '' ?>>Sedang Disewa</option>
                            <option value="dikembalikan" <?= $status === 'dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
                </form>
            </div>

            <!-- SUMMARY CARDS -->
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:20px;margin-bottom:24px;">
                <div style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);color:#fff;padding:24px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                    <div style="font-size:12px;opacity:0.9;">Total Transaksi</div>
                    <div style="font-size:32px;font-weight:700;margin:8px 0;"><?= $summary['total_transaksi'] ?? 0 ?></div>
                </div>
                <div style="background:linear-gradient(135deg, #f093fb 0%, #f5576c 100%);color:#fff;padding:24px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                    <div style="font-size:12px;opacity:0.9;">Sedang Disewa</div>
                    <div style="font-size:32px;font-weight:700;margin:8px 0;"><?= $summary['active_rentals'] ?? 0 ?></div>
                </div>
                <div style="background:linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);color:#fff;padding:24px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                    <div style="font-size:12px;opacity:0.9;">Sudah Dikembalikan</div>
                    <div style="font-size:32px;font-weight:700;margin:8px 0;"><?= $summary['completed_rentals'] ?? 0 ?></div>
                </div>
                <div style="background:linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);color:#fff;padding:24px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                    <div style="font-size:12px;opacity:0.9;">Total Revenue</div>
                    <div style="font-size:28px;font-weight:700;margin:8px 0;">Rp <?= number_format($summary['total_revenue'] ?? 0, 0, ',', '.') ?></div>
                </div>
            </div>

            <!-- TABLE -->
            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
                <?php if (count($rows) > 0): ?>
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;">
                            <thead>
                                <tr style="background:linear-gradient(90deg,#f3f4f6,#ffffff);">
                                    <th style="padding:12px;text-align:left;border-bottom:2px solid #e2e8f0;">Kode Transaksi</th>
                                    <th style="padding:12px;text-align:left;border-bottom:2px solid #e2e8f0;">Pelanggan</th>
                                    <th style="padding:12px;text-align:center;border-bottom:2px solid #e2e8f0;">Tgl Sewa</th>
                                    <th style="padding:12px;text-align:center;border-bottom:2px solid #e2e8f0;">Tgl Kembali</th>
                                    <th style="padding:12px;text-align:center;border-bottom:2px solid #e2e8f0;">Item</th>
                                    <th style="padding:12px;text-align:right;border-bottom:2px solid #e2e8f0;">Total</th>
                                    <th style="padding:12px;text-align:center;border-bottom:2px solid #e2e8f0;">Status</th>
                                    <th style="padding:12px;text-align:center;border-bottom:2px solid #e2e8f0;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $row): ?>
                                    <tr style="border-bottom:1px solid #eef2f7;">
                                        <td style="padding:12px;">
                                            <span style="background:#e0e7ff;color:#4f46e5;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">
                                                <?= htmlspecialchars($row['kode_transaksi']) ?>
                                            </span>
                                        </td>
                                        <td style="padding:12px;font-weight:500;"><?= htmlspecialchars($row['nama'] ?? 'Unknown') ?></td>
                                        <td style="padding:12px;text-align:center;"><?= date('d-m-Y', strtotime($row['tgl_sewa'])) ?></td>
                                        <td style="padding:12px;text-align:center;"><?= date('d-m-Y', strtotime($row['tgl_kembali'])) ?></td>
                                        <td style="padding:12px;text-align:center;">
                                            <span style="background:#dbeafe;color:#1e40af;padding:4px 8px;border-radius:4px;font-size:12px;">
                                                <?= $row['jumlah_item'] ?> item
                                            </span>
                                        </td>
                                        <td style="padding:12px;text-align:right;font-weight:700;">
                                            Rp <?= number_format($row['total'], 0, ',', '.') ?>
                                        </td>
                                        <td style="padding:12px;text-align:center;">
                                            <?php
                                                $badges = [
                                                    'disewa' => '<span style="background:#fef3c7;color:#92400e;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Disewa</span>',
                                                    'dikembalikan' => '<span style="background:#d1fae5;color:#065f46;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Dikembalikan</span>'
                                                ];
                                                echo $badges[$row['status']] ?? $row['status'];
                                            ?>
                                        </td>
                                        <td style="padding:12px;text-align:center;">
                                            <a href="transaksi/detail.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i> Detail</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="padding:40px;text-align:center;">
                        <div style="font-size:48px;color:#d1d5db;margin-bottom:16px;"><i class="fa fa-chart-bar"></i></div>
                        <h3 style="color:#374151;margin:0 0 8px 0;">Tidak ada data</h3>
                        <p style="color:#94a3b8;margin:0;">Coba ubah filter untuk melihat laporan lain</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php include 'views/'.$THEME.'/footer.php'; ?>
