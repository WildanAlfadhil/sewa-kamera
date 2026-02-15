<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('pengembalian');

require_once '../config/database.php';

$errors = [];
$transaksi_id = (int)($_GET['transaksi_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'CSRF token tidak valid';
    } else {
        $transaksi_id = (int)($_POST['transaksi_id'] ?? 0);
        $tgl_dikembalikan = sanitize($_POST['tgl_dikembalikan'] ?? '');
        $kondisi_barang = sanitize($_POST['kondisi_barang'] ?? 'baik');

        if ($transaksi_id === 0) $errors[] = 'Transaksi harus dipilih';
        if (empty($tgl_dikembalikan)) $errors[] = 'Tanggal pengembalian harus diisi';

        if (empty($errors)) {
            // Get transaksi data
            $transaksi = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM transaksi WHERE id = $transaksi_id"));

            if (!$transaksi) {
                $errors[] = 'Transaksi tidak ditemukan';
            } else {
                // Calculate late days and fine (per day)
                $tgl_kembali = new DateTime($transaksi['tgl_kembali']);
                $tgl_kembali_real = new DateTime($tgl_dikembalikan);
                $terlambat = max(0, $tgl_kembali_real->diff($tgl_kembali)->days);
                
                // Get total rental amount to calculate daily rate
                $daily_rate = ceil($transaksi['total'] / max(1, (new DateTime($transaksi['tgl_sewa']))->diff(new DateTime($transaksi['tgl_kembali']))->days));
                $denda = $terlambat * $daily_rate;

                $tgl_dikembalikan = mysqli_real_escape_string($connection, $tgl_dikembalikan);
                $kondisi_barang = mysqli_real_escape_string($connection, $kondisi_barang);

                $query = "INSERT INTO pengembalian (transaksi_id, tgl_dikembalikan, terlambat, denda, kondisi_barang) 
                         VALUES ($transaksi_id, '$tgl_dikembalikan', $terlambat, $denda, '$kondisi_barang')";

                if (mysqli_query($connection, $query)) {
                    // Update status transaksi
                    mysqli_query($connection, "UPDATE transaksi SET status='dikembalikan' WHERE id=$transaksi_id");
                    setFlash('Pengembalian berhasil disimpan!', 'success');
                    redirect($_SERVER['REQUEST_URI']);
                    exit();
                } else {
                    $errors[] = 'Error: ' . mysqli_error($connection);
                }
            }
        }
    }
}

$transaksi_result = mysqli_query($connection, "
    SELECT t.*, p.nama FROM transaksi t
    LEFT JOIN pelanggan p ON t.pelanggan_id = p.id
    WHERE t.status = 'disewa'
    ORDER BY t.kode_transaksi DESC
");
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <div class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
                <div>
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Input Pengembalian</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Catat pengembalian rental kamera dan lensa</p>
                </div>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);max-width:600px;">
                <?php if (!empty($errors)): ?>
                    <div style="background:#fee2e2;border:1px solid #fecaca;color:#dc2626;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
                        <strong>Kesalahan:</strong>
                        <ul style="margin:8px 0 0 0;padding-left:20px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" style="display:flex;flex-direction:column;gap:16px;">
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Transaksi Rental</label>
                        <select name="transaksi_id" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                            <option value="">-- Pilih Transaksi --</option>
                            <?php while ($row = mysqli_fetch_assoc($transaksi_result)): ?>
                                <option value="<?= $row['id'] ?>" <?= $row['id'] == $transaksi_id ? 'selected' : '' ?>><?= htmlspecialchars($row['kode_transaksi']) ?> - <?= htmlspecialchars($row['nama']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Tanggal Pengembalian</label>
                        <input type="date" name="tgl_dikembalikan" value="<?= date('Y-m-d') ?>" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Kondisi Barang</label>
                        <select name="kondisi_barang" style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak / Ada kerusakan</option>
                        </select>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:12px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fa fa-save"></i> Simpan Pengembalian</button>
                        <a href="index.php" class="btn btn-secondary" style="flex:1;text-align:center;"><i class="fa fa-times"></i> Batal</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
