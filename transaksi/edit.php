<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('transaksi');

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id === 0) {
    redirect('../transaksi/index.php');
}

$transaksi = mysqli_fetch_assoc(mysqli_query($connection, "SELECT * FROM transaksi WHERE id = $id"));

if (!$transaksi) {
    redirect('../transaksi/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'CSRF token tidak valid';
    } else {
        $tgl_sewa = sanitize($_POST['tgl_sewa'] ?? '');
        $tgl_kembali = sanitize($_POST['tgl_kembali'] ?? '');

        if (empty($tgl_sewa)) $errors[] = 'Tanggal sewa harus diisi';
        if (empty($tgl_kembali)) $errors[] = 'Tanggal kembali harus diisi';

        if (empty($errors)) {
            $tgl_sewa = mysqli_real_escape_string($connection, $tgl_sewa);
            $tgl_kembali = mysqli_real_escape_string($connection, $tgl_kembali);

            $query = "UPDATE transaksi SET tgl_sewa='$tgl_sewa', tgl_kembali='$tgl_kembali' WHERE id=$id";

            if (mysqli_query($connection, $query)) {
                redirect('../transaksi/detail.php?id=' . $id);
            } else {
                $errors[] = 'Error: ' . mysqli_error($connection);
            }
        }
    }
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
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Edit Tanggal Rental</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Ubah tanggal sewa dan kembali</p>
                </div>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);max-width:500px;">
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
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Tanggal Sewa</label>
                        <input type="date" name="tgl_sewa" value="<?= $transaksi['tgl_sewa'] ?>" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Tanggal Kembali</label>
                        <input type="date" name="tgl_kembali" value="<?= $transaksi['tgl_kembali'] ?>" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                    </div>

                    <div style="display:flex;gap:12px;margin-top:12px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fa fa-save"></i> Simpan</button>
                        <a href="detail.php?id=<?= $id ?>" class="btn btn-secondary" style="flex:1;text-align:center;"><i class="fa fa-times"></i> Batal</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
