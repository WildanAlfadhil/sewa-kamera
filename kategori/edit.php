<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('kategori');

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id === 0) {
    showAlert('ID tidak valid', 'danger');
    redirect('../kategori/index.php');
}

$query = "SELECT * FROM kategori WHERE id = $id";
$result = mysqli_query($connection, $query);

if (mysqli_num_rows($result) === 0) {
    showAlert('Kategori tidak ditemukan', 'danger');
    redirect('../kategori/index.php');
}

$kategori = mysqli_fetch_assoc($result);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'CSRF token tidak valid';
    } else {
        $nama_kategori = sanitize($_POST['nama_kategori'] ?? '');

        if (empty($nama_kategori)) $errors[] = 'Nama kategori harus diisi';

        if (empty($errors)) {
            $nama_kategori = mysqli_real_escape_string($connection, $nama_kategori);

            $query = "UPDATE kategori SET nama_kategori='$nama_kategori' WHERE id=$id";

            if (mysqli_query($connection, $query)) {
                setFlash('Kategori berhasil disimpan!', 'success');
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
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Edit Kategori</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Ubah informasi kategori</p>
                </div>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);max-width:400px;">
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
                        <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Nama Kategori</label>
                        <input type="text" name="nama_kategori" value="<?= htmlspecialchars($kategori['nama_kategori']) ?>" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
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
