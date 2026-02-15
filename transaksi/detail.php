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

$transaksi = mysqli_fetch_assoc(mysqli_query($connection, "
    SELECT t.*, p.nama, p.no_hp, p.alamat FROM transaksi t 
    LEFT JOIN pelanggan p ON t.pelanggan_id = p.id 
    WHERE t.id = $id
"));

if (!$transaksi) {
    showAlert('transaksi tidak ditemukan', 'danger');
    redirect('../transaksi/index.php');
}

$detail_result = mysqli_query($connection, "
    SELECT dt.*, 
    CASE WHEN dt.jenis = 'kamera' THEN k.nama_kamera ELSE l.nama_lensa END as nama_barang,
    CASE WHEN dt.jenis = 'kamera' THEN k.merk ELSE l.merk END as merk_barang
    FROM detail_transaksi dt
    LEFT JOIN kamera k ON dt.jenis = 'kamera' AND dt.barang_id = k.id
    LEFT JOIN lensa l ON dt.jenis = 'lensa' AND dt.barang_id = l.id
    WHERE dt.transaksi_id = $id
");

$errors = [];

// Handle tambah detail
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_detail') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'CSRF token tidak valid';
    } else {
        $jenis = sanitize($_POST['jenis'] ?? '');
        $barang_id = (int)($_POST['barang_id'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 0);
        $harga = (int)($_POST['harga'] ?? 0);

        if (empty($jenis)) $errors[] = 'Jenis barang harus dipilih';
        if ($barang_id === 0) $errors[] = 'Barang harus dipilih';
        if ($qty <= 0) $errors[] = 'Qty harus lebih dari 0';
        if ($harga < 0) $errors[] = 'Harga tidak boleh negatif';

        if (empty($errors)) {
            $subtotal = $qty * $harga;
            $query = "INSERT INTO detail_transaksi (transaksi_id, jenis, barang_id, qty, harga, subtotal) 
                     VALUES ($id, '$jenis', $barang_id, $qty, $harga, $subtotal)";

            if (mysqli_query($connection, $query)) {
                // Update total transaksi
                $total_query = "SELECT SUM(subtotal) as total FROM detail_transaksi WHERE transaksi_id = $id";
                $total = mysqli_fetch_assoc(mysqli_query($connection, $total_query))['total'] ?? 0;
                mysqli_query($connection, "UPDATE transaksi SET total = $total WHERE id = $id");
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
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Detail Rental #<?= htmlspecialchars($transaksi['kode_transaksi']) ?></h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Kelola item rental</p>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
                <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
                    <h3 style="margin:0 0 16px 0;color:#0f172a;">Informasi Pelanggan</h3>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Nama</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= htmlspecialchars($transaksi['nama']) ?></p>
                    </div>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">No HP</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= htmlspecialchars($transaksi['no_hp']) ?></p>
                    </div>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Alamat</p>
                        <p style="margin:0;color:#0f172a;font-size:13px;"><?= htmlspecialchars($transaksi['alamat']) ?></p>
                    </div>
                    <?php if (!empty($transaksi['jaminan'])): ?>
                        <div style="padding-top:12px;">
                            <p style="margin:0 0 8px 0;color:#94a3b8;font-size:12px;">Foto Jaminan</p>
                            <?php
                                // Cek apakah jaminan adalah path file atau text
                                $jaminan_path = $transaksi['jaminan'];
                                $is_image = preg_match('/\.(jpg|jpeg|png|gif)$/i', $jaminan_path);
                            ?>
                            <?php if ($is_image): ?>
                                <div style="text-align:center;">
                                    <img src="../<?= htmlspecialchars($jaminan_path) ?>" alt="Foto Jaminan" style="max-width:100%;max-height:300px;border:2px solid #e2e8f0;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                                    <div style="margin-top:10px;">
                                        <a href="../<?= htmlspecialchars($jaminan_path) ?>" target="_blank" class="btn btn-sm btn-primary" style="padding:6px 12px;"><i class="fa fa-eye"></i> Lihat Gambar</a>
                                        <a href="../<?= htmlspecialchars($jaminan_path) ?>" download class="btn btn-sm btn-success" style="padding:6px 12px;margin-left:8px;"><i class="fa fa-download"></i> Download</a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p style="margin:0;color:#0f172a;font-weight:600;"><?= htmlspecialchars($transaksi['jaminan']) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
                    <h3 style="margin:0 0 16px 0;color:#0f172a;">Informasi Rental</h3>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Tanggal Sewa</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= date('d-m-Y', strtotime($transaksi['tgl_sewa'])) ?></p>
                    </div>
                    <div style="border-bottom:1px solid #eef2f7;padding-bottom:12px;margin-bottom:12px;">
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Tanggal Kembali</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;"><?= date('d-m-Y', strtotime($transaksi['tgl_kembali'])) ?></p>
                    </div>
                    <div>
                        <p style="margin:0 0 4px 0;color:#94a3b8;font-size:12px;">Status</p>
                        <p style="margin:0;color:#0f172a;font-weight:600;">
                            <?php
                                $badges = [
                                    'disewa' => '<span style="background:#d1fae5;color:#059669;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Disewa</span>',
                                    'dikembalikan' => '<span style="background:#e0e7ff;color:#4f46e5;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600;">Dikembalikan</span>'
                                ];
                                echo $badges[$transaksi['status']] ?? $transaksi['status'];
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);margin-bottom:24px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #eef2f7;">
                    <h3 style="margin:0;color:#0f172a;">Item Rental</h3>
                    <?php if ($transaksi['status'] == 'disewa'): ?>
                        <button type="button" onclick="document.getElementById('add-form').style.display='block'" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah Item</button>
                    <?php endif; ?>
                </div>

                <?php if (mysqli_num_rows($detail_result) > 0): ?>
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;">
                            <thead>
                                <tr style="background:#f9fafb;">
                                    <th style="padding:10px 12px;text-align:left;">Jenis</th>
                                    <th style="padding:10px 12px;text-align:left;">Nama Barang</th>
                                    <th style="padding:10px 12px;text-align:center;">Qty</th>
                                    <th style="padding:10px 12px;text-align:right;">Harga</th>
                                    <th style="padding:10px 12px;text-align:right;">Subtotal</th>
                                    <?php if ($transaksi['status'] == 'disewa'): ?>
                                        <th style="padding:10px 12px;text-align:center;">Aksi</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($detail = mysqli_fetch_assoc($detail_result)): ?>
                                    <tr style="border-bottom:1px solid #eef2f7;">
                                        <td style="padding:10px 12px;"><span style="background:#e0e7ff;color:#4f46e5;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600;text-transform:uppercase;"><?= $detail['jenis'] ?></span></td>
                                        <td style="padding:10px 12px;"><strong><?= htmlspecialchars($detail['nama_barang']) ?></strong><br><small style="color:#94a3b8;"><?= htmlspecialchars($detail['merk_barang']) ?></small></td>
                                        <td style="padding:10px 12px;text-align:center;"><?= $detail['qty'] ?></td>
                                        <td style="padding:10px 12px;text-align:right;">Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                                        <td style="padding:10px 12px;text-align:right;font-weight:600;">Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></td>
                                        <?php if ($transaksi['status'] == 'disewa'): ?>
                                            <td style="padding:10px 12px;text-align:center;">
                                                <a href="detaildelete.php?id=<?= $detail['id'] ?>&transaksi_id=<?= $id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus item ini?')"><i class="fa fa-trash"></i></a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color:#94a3b8;text-align:center;padding:20px;margin:0;">Belum ada item rental</p>
                <?php endif; ?>
            </div>

            <!-- Total Summary -->
            <div style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);border-radius:12px;padding:24px;color:#fff;margin-bottom:24px;box-shadow:0 4px 15px rgba(102,126,234,0.3);">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div>
                        <p style="margin:0 0 4px 0;opacity:0.9;font-size:14px;">Total Rental</p>
                        <h2 style="margin:0;font-size:28px;font-weight:700;">Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></h2>
                    </div>
                    <div>
                        <?php if ($transaksi['status'] == 'disewa'): ?>
                            <a href="edit.php?id=<?= $id ?>" class="btn btn-light btn-sm" style="color:#667eea;"><i class="fa fa-edit"></i> Ubah Tanggal</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:12px;">
                <?php if ($transaksi['status'] == 'disewa'): ?>
                    <a href="../pengembalian/add.php?transaksi_id=<?= $id ?>" class="btn btn-success"><i class="fa fa-undo"></i> Tandai Dikembalikan</a>
                <?php endif; ?>
                <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
            </div>

            <!-- Add Detail Form (hidden by default) -->
            <?php if ($transaksi['status'] == 'disewa'): ?>
                <div id="add-form" style="display:none;background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);margin-top:24px;max-width:600px;">
                    <h3 style="margin:0 0 16px 0;color:#0f172a;">Tambah Item Rental</h3>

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
                        <input type="hidden" name="action" value="add_detail">

                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Jenis Barang</label>
                            <select name="jenis" id="jenis" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="kamera">Kamera</option>
                                <option value="lensa">Lensa</option>
                            </select>
                        </div>

                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Barang</label>
                            <select name="barang_id" id="barang_id" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                                <option value="">-- Pilih Barang --</option>
                            </select>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                            <div>
                                <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Qty</label>
                                <input type="number" name="qty" value="1" min="1" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                            </div>
                            <div>
                                <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Harga (per item)</label>
                                <input type="number" name="harga" value="0" min="0" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                            </div>
                        </div>

                        <div style="display:flex;gap:12px;margin-top:12px;">
                            <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fa fa-plus"></i> Tambah</button>
                            <button type="button" onclick="document.getElementById('add-form').style.display='none'" class="btn btn-secondary" style="flex:1;"><i class="fa fa-times"></i> Batal</button>
                        </div>
                    </form>
                </div>

                <script>
                document.getElementById('jenis').addEventListener('change', function() {
                    const jenis = this.value;
                    const barangSelect = document.getElementById('barang_id');
                    const hargaInput = document.querySelector('input[name="harga"]');
                    barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';

                    if (jenis === 'kamera') {
                        fetch('../api/get-kamera.php')
                            .then(r => r.json())
                            .then(data => {
                                data.forEach(item => {
                                    const opt = document.createElement('option');
                                    opt.value = item.id;
                                    opt.text = item.nama_kamera + ' (' + item.merk + ')';
                                    opt.dataset.harga = item.harga_sewa;
                                    barangSelect.appendChild(opt);
                                });
                            });
                    } else if (jenis === 'lensa') {
                        fetch('../api/get-lensa.php')
                            .then(r => r.json())
                            .then(data => {
                                data.forEach(item => {
                                    const opt = document.createElement('option');
                                    opt.value = item.id;
                                    opt.text = item.nama_lensa + ' (' + item.merk + ')';
                                    opt.dataset.harga = item.harga_sewa;
                                    barangSelect.appendChild(opt);
                                });
                            });
                    }
                });

                document.getElementById('barang_id').addEventListener('change', function() {
                    const selected = this.options[this.selectedIndex];
                    if (selected.dataset.harga) {
                        document.querySelector('input[name="harga"]').value = selected.dataset.harga;
                    }
                });
                </script>
            <?php endif; ?>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>