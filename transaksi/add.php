<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('transaksi');

require_once '../config/database.php';

$errors = [];
$success = false;
$struk = null;

// Get available items
$kamera_result = mysqli_query($connection, "SELECT id, nama_kamera as nama, merk, harga_sewa FROM kamera WHERE kondisi='baik' AND stok > 0 ORDER BY nama_kamera");
$lensa_result = mysqli_query($connection, "SELECT id, nama_lensa as nama, merk, harga_sewa FROM lensa WHERE kondisi='baik' AND stok > 0 ORDER BY nama_lensa");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $errors[] = 'CSRF token tidak valid';
    } else {
        $nama_pelanggan = sanitize($_POST['nama_pelanggan'] ?? '');
        $alamat_pelanggan = sanitize($_POST['alamat_pelanggan'] ?? '');
        $jaminan_pelanggan = sanitize($_POST['jaminan_pelanggan'] ?? '');
        $no_hp_pelanggan = sanitize($_POST['no_hp_pelanggan'] ?? '');
        $tgl_sewa = sanitize($_POST['tgl_sewa'] ?? '');
        $tgl_kembali = sanitize($_POST['tgl_kembali'] ?? '');

        // Handle file upload for jaminan
        $jaminan_file_path = null;
        if (isset($_FILES['jaminan_foto']) && $_FILES['jaminan_foto']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (in_array($_FILES['jaminan_foto']['type'], $allowed_types)) {
                if ($_FILES['jaminan_foto']['size'] <= $max_size) {
                    // Create upload directory if not exists
                    $upload_dir = '../uploads/jaminan/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    // Generate unique filename
                    $file_extension = pathinfo($_FILES['jaminan_foto']['name'], PATHINFO_EXTENSION);
                    $new_filename = 'jaminan_' . date('YmdHis') . '_' . uniqid() . '.' . $file_extension;
                    $target_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['jaminan_foto']['tmp_name'], $target_path)) {
                        $jaminan_file_path = 'uploads/jaminan/' . $new_filename;
                    } else {
                        $errors[] = 'Gagal mengupload file jaminan';
                    }
                } else {
                    $errors[] = 'Ukuran file terlalu besar (max 5MB)';
                }
            } else {
                $errors[] = 'Tipe file tidak diperbolehkan (hanya JPG, PNG, GIF)';
            }
        }

        // Parse items from POST and get names from database
        $items = [];
        if (isset($_POST['item_jenis']) && is_array($_POST['item_jenis'])) {
            foreach ($_POST['item_jenis'] as $key => $jenis) {
                $barang_id = (int)($_POST['item_barang'][$key] ?? 0);
                $qty = (int)($_POST['item_qty'][$key] ?? 0);
                $harga = (float)($_POST['item_harga'][$key] ?? 0);
                
                if ($barang_id > 0 && $qty > 0 && $harga > 0) {
                    // Get item name from database
                    $nama_barang = '';
                    if ($jenis == 'kamera') {
                        $barang_query = mysqli_fetch_assoc(mysqli_query($connection, "SELECT nama_kamera FROM kamera WHERE id = $barang_id"));
                        $nama_barang = $barang_query ? $barang_query['nama_kamera'] : 'Unknown';
                    } else {
                        $barang_query = mysqli_fetch_assoc(mysqli_query($connection, "SELECT nama_lensa FROM lensa WHERE id = $barang_id"));
                        $nama_barang = $barang_query ? $barang_query['nama_lensa'] : 'Unknown';
                    }
                    
                    $items[] = [
                        'jenis' => $jenis,
                        'barang_id' => $barang_id,
                        'nama' => $nama_barang,
                        'qty' => $qty,
                        'harga' => $harga,
                        'subtotal' => $qty * $harga
                    ];
                }
            }
        }

        if (empty($nama_pelanggan)) $errors[] = 'Nama pelanggan harus diisi';
        if (empty($alamat_pelanggan)) $errors[] = 'Alamat pelanggan harus diisi';
        if (empty($jaminan_pelanggan) && !$jaminan_file_path) $errors[] = 'Jaminan harus diisi atau upload foto jaminan';
        if (empty($no_hp_pelanggan)) $errors[] = 'No HP harus diisi';
        if (empty($tgl_sewa)) $errors[] = 'Tanggal sewa harus diisi';
        if (empty($tgl_kembali)) $errors[] = 'Tanggal kembali harus diisi';
        if (empty($items)) $errors[] = 'Minimal harus pilih 1 barang sewa';

        if (empty($errors)) {
            // Create new pelanggan
            $nama_pelanggan = mysqli_real_escape_string($connection, $nama_pelanggan);
            $alamat_pelanggan = mysqli_real_escape_string($connection, $alamat_pelanggan);
            $no_hp_pelanggan = mysqli_real_escape_string($connection, $no_hp_pelanggan);
            
            $query_pelanggan = "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES ('$nama_pelanggan', '$no_hp_pelanggan', '$alamat_pelanggan')";
            
            if (!mysqli_query($connection, $query_pelanggan)) {
                $errors[] = 'Error membuat pelanggan: ' . mysqli_error($connection);
            } else {
                $pelanggan_id = mysqli_insert_id($connection);
                
                // Generate kode transaksi
                $kode_transaksi = 'TRX-' . date('YmdHis');

                $tgl_sewa = mysqli_real_escape_string($connection, $tgl_sewa);
                $tgl_kembali = mysqli_real_escape_string($connection, $tgl_kembali);
                
                // Calculate total
                $total = 0;
                foreach ($items as $item) {
                    $total += $item['subtotal'];
                }

                // Insert jaminan info (text or file path)
                $jaminan_info = $jaminan_pelanggan;
                if ($jaminan_file_path) {
                    $jaminan_info = $jaminan_file_path;
                }

                $query_transaksi = "INSERT INTO transaksi (kode_transaksi, pelanggan_id, tgl_sewa, tgl_kembali, total, jaminan, status) 
                             VALUES ('$kode_transaksi', $pelanggan_id, '$tgl_sewa', '$tgl_kembali', $total, '$jaminan_info', 'disewa')";

                if (mysqli_query($connection, $query_transaksi)) {
                    $transaksi_id = mysqli_insert_id($connection);
                    
                    // Insert items
                    $all_items_ok = true;
                    foreach ($items as $item) {
                        $query_detail = "INSERT INTO detail_transaksi (transaksi_id, jenis, barang_id, qty, harga, subtotal) 
                                        VALUES ($transaksi_id, '{$item['jenis']}', {$item['barang_id']}, {$item['qty']}, {$item['harga']}, {$item['subtotal']})";
                        
                        if (!mysqli_query($connection, $query_detail)) {
                            $all_items_ok = false;
                            $errors[] = 'Error insert item: ' . mysqli_error($connection);
                            break;
                        }
                    }
                    
                    if ($all_items_ok) {
                        $success = true;
                        $struk = [
                            'kode_transaksi' => $kode_transaksi,
                            'nama_pelanggan' => $nama_pelanggan,
                            'no_hp' => $no_hp_pelanggan,
                            'alamat' => $alamat_pelanggan,
                            'jaminan' => $jaminan_pelanggan,
                            'jaminan_file' => $jaminan_file_path,
                            'tgl_sewa' => $tgl_sewa,
                            'tgl_kembali' => $tgl_kembali,
                            'items' => $items,
                            'total' => $total,
                            'transaksi_id' => $transaksi_id
                        ];
                    }
                } else {
                    $errors[] = 'Error membuat transaksi: ' . mysqli_error($connection);
                }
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
                    <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Rental Baru</h2>
                    <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Buat transaksi rental baru dengan item</p>
                </div>
            </div>

            <?php if ($success && $struk): ?>
                <!-- RECEIPT -->
                <div style="background:#fff;border-radius:12px;padding:30px;box-shadow:0 4px 15px rgba(0,0,0,0.06);max-width:600px;">
                    <div style="text-align:center;margin-bottom:24px;border-bottom:2px solid #e2e8f0;padding-bottom:20px;">
                        <div style="font-size:28px;font-weight:700;color:#0284c7;margin-bottom:8px;">📸 RENTAL KAMERA</div>
                        <div style="color:#64748b;font-size:13px;">Struk Pemesanan</div>
                    </div>

                    <div style="margin-bottom:20px;padding:16px;background:#f0f9ff;border-radius:8px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                            <span style="color:#64748b;">No. transaksi:</span>
                            <span style="font-weight:700;color:#0284c7;"><?= htmlspecialchars($struk['kode_transaksi']) ?></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:#64748b;">Tgl transaksi:</span>
                            <span style="font-weight:600;"><?= date('d-m-Y H:i') ?></span>
                        </div>
                    </div>

                    <div style="margin-bottom:20px;padding:16px;background:#fafbfc;border-radius:8px;border-left:4px solid #f59e0b;">
                        <div style="font-weight:700;color:#0f172a;margin-bottom:12px;">👤 Data Pelanggan</div>
                        <div style="font-size:14px;line-height:1.8;">
                            <div><span style="color:#64748b;">Nama:</span> <strong><?= htmlspecialchars($struk['nama_pelanggan']) ?></strong></div>
                            <div><span style="color:#64748b;">No HP:</span> <?= htmlspecialchars($struk['no_hp']) ?></div>
                            <div><span style="color:#64748b;">Alamat:</span> <?= htmlspecialchars($struk['alamat']) ?></div>
                            <div><span style="color:#64748b;">Jaminan:</span> 
                                <?php if ($struk['jaminan_file']): ?>
                                    <strong>Foto Jaminan</strong>
                                    <div style="margin-top:10px;">
                                        <img src="../<?= htmlspecialchars($struk['jaminan_file']) ?>" alt="Foto Jaminan" style="max-width:200px;border:2px solid #e2e8f0;border-radius:8px;">
                                    </div>
                                <?php else: ?>
                                    <strong><?= htmlspecialchars($struk['jaminan']) ?></strong>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom:20px;padding:16px;background:#fafbfc;border-radius:8px;border-left:4px solid #10b981;">
                        <div style="font-weight:700;color:#0f172a;margin-bottom:12px;">📅 Periode Sewa</div>
                        <div style="font-size:14px;line-height:1.8;">
                            <div><span style="color:#64748b;">Tgl Sewa:</span> <strong><?= date('d-m-Y', strtotime($struk['tgl_sewa'])) ?></strong></div>
                            <div><span style="color:#64748b;">Tgl Kembali:</span> <strong><?= date('d-m-Y', strtotime($struk['tgl_kembali'])) ?></strong></div>
                            <?php 
                                $d1 = new DateTime($struk['tgl_sewa']);
                                $d2 = new DateTime($struk['tgl_kembali']);
                                $hari_sewa = $d2->diff($d1)->days;
                            ?>
                            <div><span style="color:#64748b;">Durasi:</span> <strong><?= $hari_sewa ?> hari</strong></div>
                        </div>
                    </div>

                    <div style="margin-bottom:20px;">
                        <div style="font-weight:700;color:#0f172a;margin-bottom:12px;">📦 Item Sewa</div>
                        <div style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">
                            <?php foreach ($struk['items'] as $idx => $item): ?>
                                <div style="padding:12px 16px;border-bottom:1px solid #e2e8f0;<?= ($idx === count($struk['items']) - 1) ? 'border-bottom:none;' : '' ?>">
                                    <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                                        <div>
                                            <span style="display:inline-block;background:#e0e7ff;color:#4f46e5;padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600;margin-right:8px;">
                                                <?= strtoupper($item['jenis']) ?>
                                            </span>
                                            <span style="font-weight:600;"><?= htmlspecialchars($item['nama']) ?></span>
                                        </div>
                                        <span style="font-weight:700;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                                    </div>
                                    <div style="font-size:12px;color:#64748b;">
                                        <?= $item['qty'] ?> unit × Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);color:#fff;padding:20px 16px;border-radius:8px;text-align:center;margin-bottom:20px;">
                        <div style="font-size:12px;opacity:0.9;margin-bottom:4px;">Total Harga Sewa</div>
                        <div style="font-size:32px;font-weight:700;">Rp <?= number_format($struk['total'], 0, ',', '.') ?></div>
                    </div>

                    <div style="display:flex;gap:12px;">
                        <a href="print_struk.php?id=<?= $struk['transaksi_id'] ?>" class="btn btn-info" style="flex:1;text-align:center;"><i class="fa fa-file-pdf"></i> Struk Lengkap</a>
                        <a href="../transaksi/detail.php?id=<?= $struk['transaksi_id'] ?>" class="btn btn-primary" style="flex:1;"><i class="fa fa-list"></i> Kelola Item</a>
                        <a href="index.php" class="btn btn-secondary" style="flex:1;"><i class="fa fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
            <?php else: ?>
                <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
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

                    <form method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:16px;" id="formRental">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                        <!-- DATA PELANGGAN -->
                        <div style="background:#f0f9ff;border-left:4px solid #0284c7;padding:12px;border-radius:6px;margin-bottom:12px;">
                            <p style="margin:0;color:#0369a1;font-size:14px;font-weight:500;">📝 Data Pelanggan</p>
                        </div>

                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Nama Pelanggan <span style="color:#dc2626;">*</span></label>
                            <input type="text" name="nama_pelanggan" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                            <div>
                                <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">No HP <span style="color:#dc2626;">*</span></label>
                                <input type="text" name="no_hp_pelanggan" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;" placeholder="08xx xxxx xxxx">
                            </div>
                            <div>
                                <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Jaminan <span style="color:#dc2626;">*</span></label>
                                <input type="text" name="jaminan_pelanggan" style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;" placeholder="KTP, SIM, dll (opsional jika upload foto)">
                            </div>
                        </div>

                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Upload Foto Jaminan</label>
                            <div style="border:2px dashed #cbd5e1;border-radius:8px;padding:20px;text-align:center;cursor:pointer;background:#f8fafc;" onclick="document.getElementById('jaminan_foto').click()">
                                <i class="fa fa-cloud-upload-alt" style="font-size:48px;color:#94a3b8;margin-bottom:10px;"></i>
                                <p style="margin:0;color:#64748b;font-size:14px;">Klik untuk upload foto jaminan (KTP, SIM, dll)</p>
                                <p style="margin:5px 0 0 0;color:#94a3b8;font-size:12px;">Format: JPG, PNG, GIF (Max 5MB)</p>
                                <input type="file" id="jaminan_foto" name="jaminan_foto" accept="image/*" style="display:none;" onchange="previewImage(this)">
                            </div>
                            <div id="imagePreview" style="margin-top:10px;display:none;">
                                <img id="previewImg" src="" alt="Preview" style="max-width:200px;border:2px solid #e2e8f0;border-radius:8px;">
                                <button type="button" onclick="removeImage()" style="margin-top:5px;background:#dc2626;color:#fff;border:none;padding:5px 10px;border-radius:4px;cursor:pointer;font-size:12px;">Hapus</button>
                            </div>
                        </div>

                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Alamat <span style="color:#dc2626;">*</span></label>
                            <textarea name="alamat_pelanggan" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;min-height:80px;font-family:Arial;"></textarea>
                        </div>

                        <!-- PERIODE SEWA -->
                        <div style="border-top:1px solid #e2e8f0;padding-top:16px;margin-top:8px;background:#f8fafc;padding:16px;border-radius:6px;">
                            <div style="background:#d1fae5;border-left:4px solid #059669;padding:12px;border-radius:6px;margin-bottom:12px;">
                                <p style="margin:0;color:#047857;font-size:14px;font-weight:500;">📅 Periode Sewa</p>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                                <div>
                                    <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Tanggal Sewa <span style="color:#dc2626;">*</span></label>
                                    <input type="date" name="tgl_sewa" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                                </div>
                                <div>
                                    <label style="display:block;margin-bottom:6px;font-weight:600;color:#0f172a;">Tanggal Kembali <span style="color:#dc2626;">*</span></label>
                                    <input type="date" name="tgl_kembali" required style="width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;font-size:14px;">
                                </div>
                            </div>
                        </div>

                        <!-- ITEM SEWA -->
                        <div style="border-top:1px solid #e2e8f0;padding-top:16px;margin-top:8px;">
                            <div style="background:#fef3c7;border-left:4px solid #d97706;padding:12px;border-radius:6px;margin-bottom:12px;">
                                <p style="margin:0;color:#92400e;font-size:14px;font-weight:500;">📦 Item Sewa (Minimal 1 item)</p>
                            </div>

                            <div id="itemsContainer" style="display:flex;flex-direction:column;gap:12px;"></div>

                            <button type="button" onclick="tambahItem()" class="btn btn-secondary" style="margin-top:12px;width:100%;"><i class="fa fa-plus"></i> Tambah Item</button>
                        </div>

                        <div style="display:flex;gap:12px;margin-top:20px;">
                            <button type="submit" class="btn btn-primary" style="flex:1;"><i class="fa fa-check"></i> Proses Rental</button>
                            <a href="index.php" class="btn btn-danger" style="flex:1;text-align:center;"><i class="fa fa-times"></i> Batal</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?php include '../views/'.$THEME.'/footer.php'; ?>

<script>
let itemCount = 0;

function tambahItem() {
    itemCount++;
    const html = `
    <div style="background:#fafbfc;padding:16px;border:1px solid #e2e8f0;border-radius:8px;position:relative;" id="item-${itemCount}">
        <button type="button" onclick="hapusItem(${itemCount})" style="position:absolute;top:10px;right:10px;background:#dc2626;color:#fff;border:none;width:28px;height:28px;border-radius:4px;cursor:pointer;font-size:16px;"><i class="fa fa-trash"></i></button>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
            <div>
                <label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;">Jenis <span style="color:#dc2626;">*</span></label>
                <select name="item_jenis[]" onchange="loadBarang(${itemCount})" required style="width:100%;padding:6px 10px;border:1px solid #e2e8f0;border-radius:4px;font-size:13px;">
                    <option value="">-- Pilih --</option>
                    <option value="kamera">Kamera</option>
                    <option value="lensa">Lensa</option>
                </select>
            </div>
            <div>
                <label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;">Barang <span style="color:#dc2626;">*</span></label>
                <select name="item_barang[]" id="barang-${itemCount}" onchange="updateHarga(${itemCount})" required style="width:100%;padding:6px 10px;border:1px solid #e2e8f0;border-radius:4px;font-size:13px;">
                    <option value="">-- Pilih Barang --</option>
                </select>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:80px 80px 1fr;gap:12px;margin-bottom:12px;align-items:flex-end;">
            <div>
                <label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;">Qty <span style="color:#dc2626;">*</span></label>
                <input type="number" name="item_qty[]" value="1" min="1" onchange="updateSubtotal(${itemCount})" style="width:100%;padding:6px 10px;border:1px solid #e2e8f0;border-radius:4px;font-size:13px;">
            </div>
            <div>
                <label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;">Harga</label>
                <input type="hidden" name="item_harga[]" id="harga-${itemCount}" value="0">
                <input type="text" id="harga-display-${itemCount}" readonly style="width:100%;padding:6px 10px;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:4px;font-size:12px;">
            </div>
            <div>
                <label style="display:block;margin-bottom:4px;font-weight:600;font-size:13px;">Subtotal</label>
                <div style="padding:8px 10px;background:#e0e7ff;border-radius:4px;font-weight:700;color:#4f46e5;font-size:13px;" id="subtotal-${itemCount}">Rp 0</div>
            </div>
        </div>
    </div>
    `;
    
    document.getElementById('itemsContainer').insertAdjacentHTML('beforeend', html);
}

function hapusItem(id) {
    const el = document.getElementById(`item-${id}`);
    if (el) el.remove();
}

function loadBarang(itemId) {
    const jenis = document.querySelector(`#item-${itemId} select[name="item_jenis[]"]`).value;
    const barangSelect = document.getElementById(`barang-${itemId}`);
    
    if (!jenis) {
        barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
        return;
    }
    
    const data = <?php
        $kamera_list = [];
        mysqli_data_seek($kamera_result, 0);
        while ($row = mysqli_fetch_assoc($kamera_result)) {
            $kamera_list[] = $row;
        }
        
        $lensa_list = [];
        mysqli_data_seek($lensa_result, 0);
        while ($row = mysqli_fetch_assoc($lensa_result)) {
            $lensa_list[] = $row;
        }
        
        echo json_encode(['kamera' => $kamera_list, 'lensa' => $lensa_list]);
    ?>;
    
    const items = jenis === 'kamera' ? data.kamera : data.lensa;
    let html = '<option value="">-- Pilih Barang --</option>';
    
    items.forEach(item => {
        html += `<option value="${item.id}" data-harga="${item.harga_sewa}" data-nama="${item.nama}">${item.nama}</option>`;
    });
    
    barangSelect.innerHTML = html;
}

function updateHarga(itemId) {
    const barangSelect = document.getElementById(`barang-${itemId}`);
    const option = barangSelect.options[barangSelect.selectedIndex];
    const harga = option.dataset.harga || 0;
    
    document.getElementById(`harga-${itemId}`).value = harga;
    document.getElementById(`harga-display-${itemId}`).value = 'Rp ' + parseInt(harga).toLocaleString('id-ID');
    
    updateSubtotal(itemId);
}

function updateSubtotal(itemId) {
    const qty = parseInt(document.querySelector(`#item-${itemId} input[name="item_qty[]"]`).value) || 0;
    const harga = parseInt(document.getElementById(`harga-${itemId}`).value) || 0;
    const subtotal = qty * harga;
    
    document.getElementById(`subtotal-${itemId}`).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
}

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    document.getElementById('jaminan_foto').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('previewImg').src = '';
}
</script>