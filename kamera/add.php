<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('kamera');

require_once '../config/database.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'CSRF token tidak valid';
    } else {
        $kode_kamera = sanitize($_POST['kode_kamera'] ?? '');
        $nama_kamera = sanitize($_POST['nama_kamera'] ?? '');
        $merk = sanitize($_POST['merk'] ?? '');
        $kategori_id = (int)($_POST['kategori_id'] ?? 0);
        $stok = (int)($_POST['stok'] ?? 0);
        $harga_sewa = (int)($_POST['harga_sewa'] ?? 0);
        $kondisi = sanitize($_POST['kondisi'] ?? 'baik');

        if (empty($kode_kamera)) $errors[] = 'Kode kamera harus diisi';
        if (empty($nama_kamera)) $errors[] = 'Nama kamera harus diisi';
        if (empty($merk)) $errors[] = 'Merk harus diisi';
        if ($kategori_id == 0) $errors[] = 'Kategori harus dipilih';
        if ($stok < 0) $errors[] = 'Stok tidak boleh negatif';
        if ($harga_sewa < 0) $errors[] = 'Harga sewa tidak boleh negatif';

        if (empty($errors)) {
            if ($kategori_id == 0) {
                $errors[] = 'Kategori harus dipilih';
            } else {
                // Check if kode_kamera already exists
                $check_query = "SELECT id FROM kamera WHERE kode_kamera = ?";
                $stmt = mysqli_prepare($connection, $check_query);
                mysqli_stmt_bind_param($stmt, "s", $kode_kamera);
                mysqli_stmt_execute($stmt);
                $result_check = mysqli_stmt_get_result($stmt);
                
                if (mysqli_num_rows($result_check) > 0) {
                    $errors[] = 'Kode kamera sudah ada dalam sistem';
                } else {
                    // Use prepared statement for insert
                    $insert_query = "INSERT INTO kamera (kode_kamera, nama_kamera, merk, kategori_id, stok, harga_sewa, kondisi) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = mysqli_prepare($connection, $insert_query);
                    
                    if (!$stmt) {
                        $errors[] = 'Error prepare: ' . mysqli_error($connection);
                    } else {
                        mysqli_stmt_bind_param($stmt, "sssiiis", $kode_kamera, $nama_kamera, $merk, $kategori_id, $stok, $harga_sewa, $kondisi);
                        
                        if (mysqli_stmt_execute($stmt)) {
                            mysqli_stmt_close($stmt);
                            setFlash('Kamera berhasil ditambahkan!', 'success');
                            redirect($_SERVER['REQUEST_URI']);
                            exit();
                        } else {
                            $errors[] = 'Error: ' . mysqli_stmt_error($stmt);
                        }
                        mysqli_stmt_close($stmt);
                    }
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

$kategori_result = mysqli_query($connection, "SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <div class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:28px;padding:0 4px;">
                <div>
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Tambah Kamera</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Tambahkan kamera baru ke sistem</p>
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
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Kode Kamera</label>
                        <input type="text" name="kode_kamera" placeholder="KAM-001" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Nama Kamera</label>
                        <input type="text" name="nama_kamera" placeholder="Canon EOS R5" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Merk</label>
                        <input type="text" name="merk" placeholder="Canon" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Kategori <span style="color:red;">*</span></label>
                        <select name="kategori_id" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                            <option value="">-- Pilih Kategori --</option>
                            <?php while ($row = mysqli_fetch_assoc($kategori_result)): ?>
                                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['nama_kategori']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Stok</label>
                            <input type="number" name="stok" value="0" min="0" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Harga Sewa (per hari)</label>
                            <input type="number" name="harga_sewa" value="0" min="0" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                        </div>
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Kondisi</label>
                        <select name="kondisi" style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:12px;">
                        <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fa fa-save"></i> Simpan</button>
                        <a href="index.php" class="btn btn-secondary" style="flex:1;text-align:center;"><i class="fa fa-times"></i> Batal</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>
