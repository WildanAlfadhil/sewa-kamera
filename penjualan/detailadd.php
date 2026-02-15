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
    $schema_notice = implode('; ', $schemaErrors);
}
// master id comes from query (penjualan_id)
$master_id = (int)($_GET['penjualan_id'] ?? 0);
if (!$master_id) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) die('Invalid CSRF token.');
    $penjualan_id = (int)($_POST['penjualan_id'] ?? $master_id);
    $id_onderdil = (int)($_POST['id_onderdil'] ?? 0);
    $qty = (int)($_POST['qty'] ?? 0);

    

    
    if (!$error) {
        if ($penjualan_id <= 0) $error = 'Penjualan tidak valid.';
        if ($id_onderdil <= 0) $error = 'Pilih onderdil yang valid.';
        if ($qty <= 0) $error = 'Qty harus lebih besar dari 0.';
    }

    if (!$error) {
        // get price from onderdil
        $priceStmt = mysqli_prepare($connection, "SELECT harga_jual FROM onderdil WHERE id = ? LIMIT 1");
        if (!$priceStmt) {
            $error = 'Gagal mengambil harga onderdil.';
        } else {
            mysqli_stmt_bind_param($priceStmt, "i", $id_onderdil);
            mysqli_stmt_execute($priceStmt);
            $res = mysqli_stmt_get_result($priceStmt);
            $row = mysqli_fetch_assoc($res);
            mysqli_stmt_close($priceStmt);
            if (!$row) {
                $error = 'Onderdil tidak ditemukan.';
            } else {
                $harga = (int)$row['harga_jual'];
                $subtotal = $harga * $qty;

                // Determine FK field used by detail_penjualan
                $detail_fk_field = null;
                if (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'penjualan_id'")) > 0) {
                    $detail_fk_field = 'penjualan_id';
                } elseif (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'id_penjualan'")) > 0) {
                    $detail_fk_field = 'id_penjualan';
                }

                if (!$detail_fk_field) {
                    $error = 'Struktur tabel detail_penjualan tidak sesuai (kolom FK tidak ditemukan).';
                    $stmt = false;
                } else {
                    $insert_sql = "INSERT INTO `detail_penjualan` (`" . $detail_fk_field . "`, `id_onderdil`, `qty`, `harga`, `subtotal`) VALUES (?, ?, ?, ?, ?)";
                    $stmt = mysqli_prepare($connection, $insert_sql);
                }
                if (!$stmt) {
                    $error = 'Gagal menyiapkan query detail: ' . mysqli_error($connection);
                } else {
                    mysqli_stmt_bind_param($stmt, "iiiii", $penjualan_id, $id_onderdil, $qty, $harga, $subtotal);
                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_close($stmt);
                        // Update master total
                        updateMasterTotalFromDetail(
                            $connection,
                            'detail_penjualan',
                            'subtotal',
                            $detail_fk_field,
                            'penjualan',
                            'id',
                            'total_bayar',
                            $penjualan_id
                        );
                        redirect(dirname($_SERVER['SCRIPT_NAME']) . "/detail.php?id=$penjualan_id");
                        exit();
                    } else {
                        $error = "Gagal menyimpan item: " . mysqli_error($connection);
                    }
                }
            }
        }
    }
}
$csrfToken = generateCSRFToken();

// Fetch onderdil for dropdown
$onderdil_query = "SELECT id, kode_barang, nama_barang, merk, harga_jual FROM onderdil WHERE stok > 0 ORDER BY nama_barang ASC";
$onderdil_result = mysqli_query($connection, $onderdil_query);
$onderdil_options = '';
if ($onderdil_result && mysqli_num_rows($onderdil_result) > 0) {
    while ($onderdil = mysqli_fetch_assoc($onderdil_result)) {
        $label = htmlspecialchars($onderdil['nama_barang'] . ' (' . $onderdil['kode_barang'] . ') - Rp ' . number_format($onderdil['harga_jual'], 0, ',', '.'));
        $onderdil_options .= '<option value="' . $onderdil['id'] . '">' . $label . '</option>';
    }
} else {
    $onderdil_options = '<option value="">-- Tidak ada onderdil tersedia --</option>';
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
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Tambah Item ke Penjualan</h2>
                </div>
                <a href="detail.php?id=<?= $master_id ?>" class="btn" style="background:#e5e7eb;color:#374151;text-decoration:none;"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);max-width:600px;">
                <?php if ($error): ?>
                <?= showAlert($error, 'danger') ?>
                <?php endif; ?>
                <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <input type="hidden" name="penjualan_id" value="<?= $master_id ?>">
                                <div class="mb-3">
                <label class="form-label">Pilih Onderdil</label>
                <select name="id_onderdil" class="form-control" required>
                    <option value="">-- Pilih Onderdil --</option>
                    <?= $onderdil_options ?>
                </select>
                </div>
                                <div class="mb-3">
                <label class="form-label">Qty</label>
                <input type="number" name="qty" class="form-control" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Item</button>
                <a href="detail.php?id=<?= $master_id ?>" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </main>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
