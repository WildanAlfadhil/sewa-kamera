<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('pelanggan');

require_once '../config/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'CSRF token tidak valid';
    } else {
        $nama = sanitize($_POST['nama'] ?? '');
        $no_hp = sanitize($_POST['no_hp'] ?? '');
        $alamat = sanitize($_POST['alamat'] ?? '');

        if (empty($nama)) $errors[] = 'Nama harus diisi';
        if (empty($no_hp)) $errors[] = 'No HP harus diisi';
        if (empty($alamat)) $errors[] = 'Alamat harus diisi';

        if (empty($errors)) {
            $nama = mysqli_real_escape_string($connection, $nama);
            $no_hp = mysqli_real_escape_string($connection, $no_hp);
            $alamat = mysqli_real_escape_string($connection, $alamat);

            $query = "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')";

            if (mysqli_query($connection, $query)) {
                setFlash('Pelanggan berhasil ditambahkan!', 'success');
                redirect($_SERVER['REQUEST_URI']);
                exit();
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
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Tambah Pelanggan</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Daftarkan pelanggan baru ke sistem</p>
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
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Nama Lengkap</label>
                        <input type="text" name="nama" placeholder="Nama pelanggan" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">No HP</label>
                        <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                    </div>

                    <div>
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Alamat</label>
                        <textarea name="alamat" placeholder="Alamat lengkap" required rows="4" style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;font-family:inherit;"></textarea>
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
