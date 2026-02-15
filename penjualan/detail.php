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
// Ensure schema has required columns for penjualan/detail features
$schemaErrors = ensurePenjualanSchema($connection);
if (!empty($schemaErrors)) {
    // keep going but surface a notice
    $schema_notice = implode('; ', $schemaErrors);
}
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('../penjualan/index.php');
$stmt = mysqli_prepare($connection, "SELECT * FROM `penjualan` WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$penjualan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$penjualan) redirect('../penjualan/index.php');

// Detect if status_bayar column exists
$has_status_bayar_col = (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `penjualan` LIKE 'status_bayar'")) > 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_lunas'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token.');
    }
    if ($has_status_bayar_col && ($penjualan['status_bayar'] ?? '') !== 'LUNAS') {
        // mark as paid: set status, bayar=total, total_bayar, kembalian=0, paid_at=NOW()
            // read submitted bayar amount if present
            $submitted_bayar = isset($_POST['bayar_amount']) ? (float)str_replace(',', '.', $_POST['bayar_amount']) : null;
            if ($submitted_bayar === null) {
                // fallback to full payment
                $submitted_bayar = (float)$penjualan['total'];
            }

            // require bayar >= total to mark LUNAS
            if ($submitted_bayar < (float)$penjualan['total']) {
                $error_notice = 'Jumlah bayar harus >= total penjualan untuk menandai LUNAS.';
            } else {
                $kembalian = $submitted_bayar - (float)$penjualan['total'];
                $updateSql = "UPDATE `penjualan` SET `status_bayar` = 'LUNAS', `bayar` = ?, `total_bayar` = ?, `kembalian` = ?, `paid_at` = NOW() WHERE `id` = ?";
                $updateStmt = mysqli_prepare($connection, $updateSql);
                if ($updateStmt) {
                    mysqli_stmt_bind_param($updateStmt, "dddi", $submitted_bayar, $submitted_bayar, $kembalian, $id);
                    mysqli_stmt_execute($updateStmt);
                    mysqli_stmt_close($updateStmt);
                }
                // refresh penjualan values for display
                $stmt = mysqli_prepare($connection, "SELECT * FROM `penjualan` WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                $penjualan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                mysqli_stmt_close($stmt);
            }
    }
    redirect($_SERVER['REQUEST_URI']);
}

// Determine FK field in detail_penjualan (penjualan_id or id_penjualan)
$detail_fk_field = null;
if (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'penjualan_id'")) > 0) {
    $detail_fk_field = 'penjualan_id';
} elseif (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'id_penjualan'")) > 0) {
    $detail_fk_field = 'id_penjualan';
}

// Fetch details; guard against query failure
if ($detail_fk_field) {
    $details = mysqli_query($connection, "SELECT * FROM `detail_penjualan` WHERE `$detail_fk_field` = $id");
    if ($details === false) {
        $details = null; // indicate no result
    }
} else {
    $details = null;
}
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <main class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
                <div>
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Detail Penjualan #<?= $penjualan['id'] ?></h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Status: 
                        <?php if (($penjualan['status_bayar'] ?? '') === 'LUNAS'): ?>
                            <span style="background:#10b981;color:#fff;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:600;">LUNAS</span>
                        <?php else: ?>
                            <span style="background:#f59e0b;color:#fff;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:600;">PENDING</span>
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <a href="nota.php?id=<?= $id ?>" target="_blank" class="btn" style="background:#3b82f6;color:#fff;text-decoration:none;"><i class="fa fa-print"></i> Cetak Nota</a>
                </div>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);margin-bottom:24px;">
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:20px;">
                    <div>
                        <p style="color:#94a3b8;font-size:0.875rem;margin:0 0 4px 0;">No Faktur</p>
                        <p style="color:#0f172a;font-size:1.125rem;font-weight:600;margin:0;"><?= htmlspecialchars($penjualan['no_faktur']) ?></p>
                    </div>
                    <div>
                        <p style="color:#94a3b8;font-size:0.875rem;margin:0 0 4px 0;">Tanggal</p>
                        <p style="color:#0f172a;font-size:1.125rem;font-weight:600;margin:0;"><?= date('d-m-Y H:i', strtotime($penjualan['tanggal'])) ?></p>
                    </div>
                    <div>
                        <p style="color:#94a3b8;font-size:0.875rem;margin:0 0 4px 0;">Total</p>
                        <p style="color:#0f172a;font-size:1.125rem;font-weight:600;margin:0;">Rp <?= number_format($penjualan['total'],0,',','.') ?></p>
                    </div>
                    <div>
                        <p style="color:#94a3b8;font-size:0.875rem;margin:0 0 4px 0;">Bayar</p>
                        <p style="color:#0f172a;font-size:1.125rem;font-weight:600;margin:0;">Rp <?= number_format($penjualan['bayar'],0,',','.') ?></p>
                    </div>
                </div>
                <?php if ($has_status_bayar_col && ($penjualan['status_bayar'] ?? '') !== 'LUNAS'): ?>
                    <form method="POST" style="display:flex;gap:8px;align-items:center;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCSRFToken()) ?>">
                        <input type="hidden" name="set_lunas" value="1">
                        <div style="display:flex;gap:8px;align-items:center;">
                            <label style="margin:0;color:#374151;font-size:14px;">Jumlah Bayar:</label>
                            <input type="number" name="bayar_amount" step="0.01" min="0" value="<?= htmlspecialchars($penjualan['bayar'] ?? $penjualan['total']) ?>" style="padding:8px;border:1px solid #e5e7eb;border-radius:6px;width:160px;">
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Tandai LUNAS</button>
                    </form>
                <?php endif; ?>
            </div>

            <?php if (($penjualan['status_bayar'] ?? '') === 'LUNAS'): ?>
                <div style="background:#f8fafc;border:1px solid #e6f0ff;border-radius:12px;padding:18px;margin-bottom:18px;">
                    <h4 style="margin:0 0 8px 0;color:#0f172a;">Nota Pelunasan</h4>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;">
                        <div style="flex:1;min-width:200px;">
                            <p style="margin:0;color:#6b7280;">No Faktur</p>
                            <p style="margin:4px 0 0 0;font-weight:700;"><?= htmlspecialchars($penjualan['no_faktur']) ?></p>
                        </div>
                        <div style="flex:1;min-width:200px;">
                            <p style="margin:0;color:#6b7280;">Tanggal Penjualan</p>
                            <p style="margin:4px 0 0 0;font-weight:700;"><?= date('d-m-Y H:i', strtotime($penjualan['tanggal'])) ?></p>
                        </div>
                        <div style="flex:1;min-width:200px;">
                            <p style="margin:0;color:#6b7280;">Tanggal Pelunasan</p>
                            <p style="margin:4px 0 0 0;font-weight:700;"><?= htmlspecialchars($penjualan['paid_at'] ?? '-') ?></p>
                        </div>
                        <div style="flex:1;min-width:200px;text-align:right;">
                            <p style="margin:0;color:#6b7280;">Total Bayar</p>
                            <p style="margin:4px 0 0 0;font-weight:800;color:#0f172a;">Rp <?= number_format($penjualan['total_bayar'] ?? $penjualan['total'],0,',','.') ?></p>
                        </div>
                    </div>
                    <div style="margin-top:12px;text-align:right;">
                        <button onclick="window.print();" class="btn btn-outline-primary">Cetak Nota</button>
                    </div>
                </div>
            <?php endif; ?>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                    <h3 style="margin:0;font-size:1.25rem;font-weight:700;color:#0f172a;">Daftar Item</h3>
                    <?php if ($has_status_bayar_col && ($penjualan['status_bayar'] ?? '') !== 'LUNAS'): ?>
                        <a href="detailadd.php?penjualan_id=<?= $id ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Item</a>
                    <?php endif; ?>
                </div>
                <?php if ($details && mysqli_num_rows($details) > 0): ?>
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;">
                            <thead>
                                <tr style="background:linear-gradient(90deg,#f3f4f6,#ffffff);">
                                    <th style="padding:10px 12px;text-align:left;">ID Onderdil</th>
                                    <th style="padding:10px 12px;text-align:right;">Qty</th>
                                    <th style="padding:10px 12px;text-align:right;">Harga</th>
                                    <th style="padding:10px 12px;text-align:right;">Subtotal</th>
                                    <?php if ($has_status_bayar_col && ($penjualan['status_bayar'] ?? '') !== 'LUNAS'): ?><th style="padding:10px 12px;text-align:center;">Aksi</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($details && ($detail = mysqli_fetch_assoc($details))): ?>
                                    <tr style="border-bottom:1px solid #eef2f7;">
                                            <?php $product_name = getFieldValue('onderdil','nama_barang','id',$detail['id_onderdil']); ?>
                                            <td style="padding:10px 12px;"><?= htmlspecialchars($product_name ?: $detail['id_onderdil']) ?></td>
                                        <td style="padding:10px 12px;text-align:right;"><?= htmlspecialchars($detail['qty']) ?></td>
                                        <td style="padding:10px 12px;text-align:right;">Rp <?= number_format($detail['harga'],0,',','.') ?></td>
                                        <td style="padding:10px 12px;text-align:right;">Rp <?= number_format($detail['subtotal'],0,',','.') ?></td>
                                        <?php if ($has_status_bayar_col && ($penjualan['status_bayar'] ?? '') !== 'LUNAS'): ?>
                                            <td style="padding:10px 12px;text-align:center;">
                                                <a href="detaildelete.php?id=<?= $detail['id'] ?>&master_id=<?=$id;?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus item ini?')"><i class="fa fa-trash"></i> Hapus</a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="padding:40px;text-align:center;">
                        <div style="font-size:48px;color:#d1d5db;margin-bottom:16px;"><i class="fa fa-inbox"></i></div>
                        <h3 style="color:#374151;margin:0 0 8px 0;">Belum ada item</h3>
                        <p style="color:#94a3b8;margin:0;">Tambahkan item untuk melanjutkan</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
