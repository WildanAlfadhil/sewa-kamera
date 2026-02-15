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

$error = $success = '';

// Load daftar onderdil untuk select
$onderdil_result = mysqli_query($connection, "SELECT id, kode_barang, nama_barang, harga_jual FROM `onderdil` ORDER BY nama_barang");
// Detect if penjualan table has `total_bayar` column
$has_total_bayar_col = (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `penjualan` LIKE 'total_bayar'")) > 0);
// Detect if penjualan table has `status_bayar` column
$has_status_bayar_col = (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `penjualan` LIKE 'status_bayar'")) > 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token.');
    }
    $no_faktur_post = trim($_POST['no_faktur'] ?? '');
    $tanggal_post = trim($_POST['tanggal'] ?? '');
    $id_user_post = $_SESSION['user_id'];
    $items = $_POST['items'] ?? [];
    
    // Validate no_faktur
    if (empty($no_faktur_post)) {
        $error = "No Faktur tidak boleh kosong.";
    }
    
    // Validate ada items yang dipilih
    if (empty($error) && empty($items)) {
        $error = "Minimal pilih 1 onderdil untuk dijual.";
    }
    
    // Calculate total
    $total = 0;
    if (empty($error)) {
        foreach ($items as $item) {
            $id_onderdil = (int)$item['id'];
            $qty = (int)$item['qty'];
            $harga = (int)$item['harga'];
            $total += ($qty * $harga);
        }
        
        if ($total <= 0) {
            $error = "Total harus lebih besar dari 0.";
        }
    }
    
    if (empty($error)) {
        // Build insert dynamically depending on columns present (total_bayar, status_bayar)
        $fields = ['no_faktur', 'tanggal', 'total', 'bayar', 'kembalian', 'id_user'];
        if ($has_total_bayar_col) $fields[] = 'total_bayar';
        if ($has_status_bayar_col) $fields[] = 'status_bayar';

        $placeholders = implode(',', array_fill(0, count($fields), '?'));
        $insert_sql = "INSERT INTO `penjualan` (`" . implode('`,`', $fields) . "`) VALUES ($placeholders)";

        $stmt = mysqli_prepare($connection, $insert_sql);

        if ($stmt === false) {
            $error = "Error preparing statement: " . mysqli_error($connection);
        } else {
            $bayar = 0;
            $kembalian = 0;
            $status_val = 'pending';

            // Prepare types and params in order
            $types = 'ssiiii'; // no_faktur, tanggal, total, bayar, kembalian, id_user
            $params = [$no_faktur_post, $tanggal_post, $total, $bayar, $kembalian, $id_user_post];
            if ($has_total_bayar_col) {
                $types .= 'i';
                $params[] = 0; // total_bayar default
            }
            if ($has_status_bayar_col) {
                $types .= 's';
                $params[] = $status_val;
            }

            // Bind params dynamically
            $bind_names = [];
            $bind_names[] = $types;
            for ($i = 0; $i < count($params); $i++) {
                $bind_names[] = &$params[$i];
            }
            call_user_func_array([$stmt, 'bind_param'], $bind_names);

            if (mysqli_stmt_execute($stmt)) {
                $penjualan_id = mysqli_insert_id($connection);
                
                // Insert detail items (use the FK column present in detail_penjualan)
                $detail_fk_field = null;
                if (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'penjualan_id'")) > 0) {
                    $detail_fk_field = 'penjualan_id';
                } elseif (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'id_penjualan'")) > 0) {
                    $detail_fk_field = 'id_penjualan';
                }

                foreach ($items as $item) {
                    $id_onderdil = (int)$item['id'];
                    $qty = (int)$item['qty'];
                    $harga = (int)$item['harga'];
                    $subtotal = $qty * $harga;

                    if (!$detail_fk_field) continue;

                    $insert_sql = "INSERT INTO `detail_penjualan` (`$detail_fk_field`, `id_onderdil`, `qty`, `harga`, `subtotal`) VALUES (?, ?, ?, ?, ?)";
                    $detail_stmt = mysqli_prepare($connection, $insert_sql);

                    if ($detail_stmt === false) {
                        // log or collect error but continue
                        continue;
                    }
                    mysqli_stmt_bind_param($detail_stmt, "iiiii", $penjualan_id, $id_onderdil, $qty, $harga, $subtotal);
                    mysqli_stmt_execute($detail_stmt);
                    mysqli_stmt_close($detail_stmt);
                }
                
                header("Location: detail.php?id=$penjualan_id");
                exit();
            } else {
                $error = "Gagal menyimpan penjualan: " . mysqli_error($connection);
            }
            mysqli_stmt_close($stmt);
        }
    }
}

$csrfToken = generateCSRFToken();
$no_faktur = uniqid();
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<div class="wrapper">
    <?php include '../views/'.$THEME.'/sidebar.php'; ?>
    <main class="main">
        <?php include '../views/'.$THEME.'/topnav.php'; ?>
        <div class="content">
            <div style="margin-bottom:28px;">
                <h2 style="margin:0;font-size:26px;font-weight:700;color:#0f172a;">Tambah Penjualan</h2>
                <p style="margin:4px 0 0 0;color:#94a3b8;font-size:14px;">Buat penjualan baru dengan memilih onderdil</p>
            </div>

            <div style="background:#fff;border-radius:12px;padding:28px;box-shadow:0 4px 15px rgba(0,0,0,0.06);">
            <?php if ($error): ?>
                <?= showAlert($error, 'danger') ?>
            <?php endif; ?>
            <form method="POST" id="form-penjualan">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                
                <!-- Header Penjualan -->
                <div style="margin-bottom:24px;padding-bottom:24px;border-bottom:1px solid #eef2f7;">
                    <h3 style="margin:0 0 16px 0;font-size:1rem;font-weight:600;color:#0f172a;">Data Penjualan</h3>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:#374151;font-size:14px;">No Faktur</label>
                            <input type="text" name="no_faktur" value="<?= $no_faktur; ?>" style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;" readonly>
                        </div>
                        <div>
                            <label style="display:block;margin-bottom:6px;font-weight:500;color:#374151;font-size:14px;">Tanggal</label>
                            <input type="datetime-local" name="tanggal" style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;" value="<?= date('Y-m-d\TH:i') ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Pilih Onderdil -->
                <div style="margin-bottom:24px;">
                    <h3 style="margin:0 0 16px 0;font-size:1rem;font-weight:600;color:#0f172a;">Pilih Onderdil</h3>
                    <div id="items-container" style="display:flex;flex-direction:column;gap:12px;">
                        <div class="item-row" style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:8px;padding:12px;background:#f9fafb;border-radius:8px;align-items:center;">
                            <div>
                                <label style="display:block;margin-bottom:4px;font-weight:500;color:#374151;font-size:12px;">Onderdil</label>
                                <select name="items[0][id]" class="onderdil-select" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;" required>
                                    <option value="">-- Pilih Onderdil --</option>
                                    <?php if ($onderdil_result): 
                                        mysqli_data_seek($onderdil_result, 0);
                                        while($o = mysqli_fetch_assoc($onderdil_result)): ?>
                                        <option value="<?= $o['id'] ?>" data-price="<?= $o['harga_jual'] ?>" data-name="<?= htmlspecialchars($o['nama_barang']) ?>">
                                            <?= htmlspecialchars($o['nama_barang']) ?> (Rp <?= number_format($o['harga_jual'],0,',','.') ?>)
                                        </option>
                                    <?php endwhile; endif; ?>
                                </select>
                            </div>
                            <div>
                                <label style="display:block;margin-bottom:4px;font-weight:500;color:#374151;font-size:12px;">Qty</label>
                                <input type="number" name="items[0][qty]" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;" value="1" min="1" required>
                            </div>
                            <div>
                                <label style="display:block;margin-bottom:4px;font-weight:500;color:#374151;font-size:12px;">Harga</label>
                                <input type="number" name="items[0][harga]" class="item-harga" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;" value="0" readonly>
                            </div>
                            <div>
                                <label style="display:block;margin-bottom:4px;font-weight:500;color:#374151;font-size:12px;\">Subtotal</label>
                                <div class="item-subtotal" style="padding:8px;font-weight:600;color:#0f172a;">Rp 0</div>
                            </div>
                            <div>
                                <button type="button" class="btn-remove-item" style="padding:8px 12px;background:#ef4444;color:white;border:none;border-radius:6px;cursor:pointer;font-size:13px;" onclick="removeItem(this)">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary" style="margin-top:12px;" onclick="addItem()"><i class="fa fa-plus"></i> Tambah Item</button>
                </div>

                <!-- Total -->
                <div style="background:#f0f9ff;border:1px solid #bfdbfe;border-radius:8px;padding:16px;margin-bottom:24px;">
                    <div style="text-align:right;">
                        <p style="color:#0c4a6e;margin:0 0 8px 0;">Total Penjualan:</p>
                        <div id="total-display" style="font-size:1.5rem;font-weight:700;color:#0f172a;">Rp 0</div>
                    </div>
                </div>

                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Penjualan</button>
                    <a href="index.php" class="btn" style="background:#e5e7eb;color:#374151;text-decoration:none;"><i class="fa fa-times"></i> Batal</a>
                </div>
            </form>
            </div>
        </div>
    </main>
</div>

<script>
let itemCount = 1;

function addItem() {
    const container = document.getElementById('items-container');
    const newRow = document.createElement('div');
    newRow.className = 'item-row';
    newRow.style.cssText = 'display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:8px;padding:12px;background:#f9fafb;border-radius:8px;align-items:center;';
    
    newRow.innerHTML = `
        <div>
            <label style="display:block;margin-bottom:4px;font-weight:500;color:#374151;font-size:12px;">Onderdil</label>
            <select name="items[${itemCount}][id]" class="onderdil-select" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;" required onchange="updateItemPrice(this)">
                <option value="">-- Pilih Onderdil --</option>
                <?php if ($onderdil_result): 
                    mysqli_data_seek($onderdil_result, 0);
                    while($o = mysqli_fetch_assoc($onderdil_result)): ?>
                    <option value="<?= $o['id'] ?>" data-price="<?= $o['harga_jual'] ?>" data-name="<?= htmlspecialchars($o['nama_barang']) ?>">
                        <?= htmlspecialchars($o['nama_barang']) ?> (Rp <?= number_format($o['harga_jual'],0,',','.') ?>)
                    </option>
                <?php endwhile; endif; ?>
            </select>
        </div>
        <div>
            <label style="display:block;margin-bottom:4px;font-weight:500;color:#374151;font-size:12px;">Qty</label>
            <input type="number" name="items[${itemCount}][qty]" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;" value="1" min="1" required onchange="calculateSubtotal(this)">
        </div>
        <div>
            <label style="display:block;margin-bottom:4px;font-weight:500;color:#374151;font-size:12px;">Harga</label>
            <input type="number" name="items[${itemCount}][harga]" class="item-harga" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;" value="0" readonly>
        </div>
        <div>
            <label style="display:block;margin-bottom:4px;font-weight:500;color:#374151;font-size:12px;">Subtotal</label>
            <div class="item-subtotal" style="padding:8px;font-weight:600;color:#0f172a;">Rp 0</div>
        </div>
        <div>
            <button type="button" class="btn-remove-item" style="padding:8px 12px;background:#ef4444;color:white;border:none;border-radius:6px;cursor:pointer;font-size:13px;" onclick="removeItem(this)">Hapus</button>
        </div>
    `;
    
    container.appendChild(newRow);
    itemCount++;
    
    // Attach event listener ke select yang baru
    newRow.querySelector('.onderdil-select').addEventListener('change', function() {
        updateItemPrice(this);
    });
    
    newRow.querySelector('input[type="number"]').addEventListener('change', function() {
        calculateSubtotal(this);
    });
}

function updateItemPrice(selectElement) {
    const price = selectElement.options[selectElement.selectedIndex].getAttribute('data-price') || 0;
    const row = selectElement.closest('.item-row');
    row.querySelector('.item-harga').value = price;
    calculateSubtotal(row.querySelector('input[name*="[qty]"]'));
}

function calculateSubtotal(qtyInput) {
    const row = qtyInput.closest('.item-row');
    const qty = parseInt(qtyInput.value) || 0;
    const harga = parseInt(row.querySelector('.item-harga').value) || 0;
    const subtotal = qty * harga;
    row.querySelector('.item-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    updateTotal();
}

function removeItem(button) {
    const container = document.getElementById('items-container');
    if (container.children.length > 1) {
        button.closest('.item-row').remove();
        updateTotal();
    } else {
        alert('Minimal ada 1 item harus dipilih!');
    }
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.item-subtotal').forEach(el => {
        const text = el.textContent.replace('Rp ', '').replace(/\./g, '');
        total += parseInt(text) || 0;
    });
    document.getElementById('total-display').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

// Setup first item select
document.querySelector('.onderdil-select').addEventListener('change', function() {
    updateItemPrice(this);
});

document.querySelector('input[name="items[0][qty]"]').addEventListener('change', function() {
    calculateSubtotal(this);
});
</script>

<?php include '../views/'.$THEME.'/footer.php'; ?>
