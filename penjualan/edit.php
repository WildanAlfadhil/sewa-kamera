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
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('index.php');
$stmt = mysqli_prepare($connection, "SELECT * FROM `penjualan` WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$penjualan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$penjualan) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) die('Invalid CSRF token.');
    $no_faktur_post = trim($_POST['no_faktur'] ?? '');
    $tanggal_post = trim($_POST['tanggal'] ?? '');
    $total_post = trim($_POST['total'] ?? '');
    $bayar_post = trim($_POST['bayar'] ?? '');
    $kembalian_post = trim($_POST['kembalian'] ?? '');
    $id_user_post = trim($_POST['id_user'] ?? '');
    // All optional
    if (!$error) {
        $stmt = mysqli_prepare($connection, "UPDATE `penjualan` SET `no_faktur` = ?, `tanggal` = ?, `total` = ?, `bayar` = ?, `kembalian` = ?, `id_user` = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssiiiii", $no_faktur_post, $tanggal_post, $total_post, $bayar_post, $kembalian_post, $id_user_post, $id);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            $stmt = mysqli_prepare($connection, "SELECT * FROM `penjualan` WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $penjualan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        } else {
            $error = "Gagal memperbarui penjualan.";
        }
        mysqli_stmt_close($stmt);
    }
}
$csrfToken = generateCSRFToken();
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <main class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">
            <div style="margin-bottom:28px;">
                <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Edit Penjualan</h2>
                <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Perbarui data penjualan #<?= $penjualan['id'] ?></p>
            </div>

            <div style="background:#fff;border-radius:12px;padding:28px;box-shadow:0 4px 15px rgba(0,0,0,0.06);max-width:700px;">
            <?php if ($error): ?>
                <?= showAlert($error, 'danger') ?>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <div style="margin-bottom:18px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:#374151;font-size:14px;">No Faktur</label>
                    <input type="text" name="no_faktur" style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;" value="<?= htmlspecialchars($penjualan['no_faktur']) ?>">
                </div>
                <div style="margin-bottom:18px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:#374151;font-size:14px;">Tanggal</label>
                    <input type="datetime-local" name="tanggal" style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;" value="<?= date('Y-m-d\TH:i', strtotime($penjualan['tanggal'])) ?>">
                </div>
                <div style="margin-bottom:18px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:#374151;font-size:14px;">Total</label>
                    <input type="number" name="total" style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;" value="<?= $penjualan['total'] ?>" min="0">
                </div>
                <div style="margin-bottom:18px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:#374151;font-size:14px;">Bayar</label>
                    <input type="number" name="bayar" style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;" value="<?= $penjualan['bayar'] ?>" min="0">
                </div>
                <div style="margin-bottom:18px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:#374151;font-size:14px;">Kembalian</label>
                    <input type="number" name="kembalian" style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;" value="<?= $penjualan['kembalian'] ?>" min="0">
                </div>
                <div style="margin-bottom:24px;">
                    <label style="display:block;margin-bottom:6px;font-weight:500;color:#374151;font-size:14px;">Id User</label>
                    <input type="number" name="id_user" style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;" value="<?= $penjualan['id_user'] ?>" min="1">
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Perbarui</button>
                    <a href="index.php" class="btn" style="background:#e5e7eb;color:#374151;text-decoration:none;"><i class="fa fa-times"></i> Batal</a>
                </div>
            </form>
            </div>
        </div>
    </main>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
