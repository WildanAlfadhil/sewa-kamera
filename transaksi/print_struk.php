<?php
session_start();
require_once '../config/database.php';
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('transaksi');

$transaksi_id = (int)($_GET['id'] ?? 0);

if ($transaksi_id === 0) {
    die('Transaksi ID tidak valid');
}

$transaksi = mysqli_fetch_assoc(mysqli_query($connection, "
    SELECT t.*, p.nama, p.no_hp, p.alamat FROM transaksi t 
    LEFT JOIN pelanggan p ON t.pelanggan_id = p.id 
    WHERE t.id = $transaksi_id
"));

if (!$transaksi) {
    die('Transaksi tidak ditemukan');
}

$detail_result = mysqli_query($connection, "
    SELECT dt.*, 
    CASE WHEN dt.jenis = 'kamera' THEN k.nama_kamera ELSE l.nama_lensa END as nama_barang,
    CASE WHEN dt.jenis = 'kamera' THEN k.merk ELSE l.merk END as merk_barang
    FROM detail_transaksi dt
    LEFT JOIN kamera k ON dt.jenis = 'kamera' AND dt.barang_id = k.id
    LEFT JOIN lensa l ON dt.jenis = 'lensa' AND dt.barang_id = l.id
    WHERE dt.transaksi_id = $transaksi_id
");

$items = [];
$total = 0;
while ($row = mysqli_fetch_assoc($detail_result)) {
    $items[] = $row;
    $total += $row['subtotal'];
}

$d1 = new DateTime($transaksi['tgl_sewa']);
$d2 = new DateTime($transaksi['tgl_kembali']);
$hari_sewa = $d2->diff($d1)->days;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk - <?= htmlspecialchars($transaksi['kode_transaksi']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            line-height: 1.4;
            color: #000;
            background: #fff;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        
        .container {
            max-width: 80mm;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px dashed #000;
        }
        
        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 12px;
            color: #666;
        }
        
        .info-section {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #999;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 3px;
        }
        
        .info-label {
            font-weight: bold;
            width: 45%;
        }
        
        .info-value {
            width: 55%;
            text-align: right;
            word-break: break-word;
        }
        
        .items-header {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #000;
        }
        
        .item-row {
            font-size: 12px;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #ddd;
        }
        
        .item-name {
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #555;
        }
        
        .total-section {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px solid #000;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed #999;
            font-size: 11px;
            color: #666;
        }
        
        .button-group {
            text-align: center;
            margin-top: 20px;
        }

        /* Print button inside receipt actions */
        .button-group .btn-print {
            padding: 10px 20px;
            margin: 0 6px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            border-radius: 6px;
            background: #0284c7;
            color: white;
            display: inline-block;
        }

        .button-group .btn-print:hover { background: #0369a1; }

        /* Back link styled to visually sit on the receipt card */
        .button-group .btn-back {
            display: inline-block;
            padding: 8px 14px;
            margin: 0 6px;
            font-size: 13px;
            text-decoration: none;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            box-shadow: 0 1px 0 rgba(0,0,0,0.03);
        }

        .button-group .btn-back:hover { background: #f8fafc; }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1>📸 RENTAL KAMERA</h1>
            <p>Struk Pemesanan Penyewaan</p>
        </div>
        
        <!-- TRANSACTION INFO -->
        <div class="info-section">
            <div class="info-row">
                <span class="info-label">No. Transaksi:</span>
                <span class="info-value"><?= htmlspecialchars($transaksi['kode_transaksi']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tgl Transaksi:</span>
                <span class="info-value"><?= date('d-m-Y H:i') ?></span>
            </div>
        </div>
        
        <!-- CUSTOMER INFO -->
        <div class="info-section">
            <div class="info-row" style="font-weight: bold; margin-bottom: 8px;">
                <span>DATA PELANGGAN</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama:</span>
                <span class="info-value"><?= htmlspecialchars($transaksi['nama']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">No HP:</span>
                <span class="info-value"><?= htmlspecialchars($transaksi['no_hp']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Alamat:</span>
                <span class="info-value"><?= htmlspecialchars(substr($transaksi['alamat'], 0, 30)) ?></span>
            </div>
        </div>
        
        <!-- RENTAL PERIOD -->
        <div class="info-section">
            <div class="info-row" style="font-weight: bold; margin-bottom: 8px;">
                <span>PERIODE SEWA</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tgl Sewa:</span>
                <span class="info-value"><?= date('d-m-Y', strtotime($transaksi['tgl_sewa'])) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Tgl Kembali:</span>
                <span class="info-value"><?= date('d-m-Y', strtotime($transaksi['tgl_kembali'])) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Durasi:</span>
                <span class="info-value"><?= $hari_sewa ?> hari</span>
            </div>
        </div>
        
        <!-- ITEMS -->
        <div class="info-section">
            <div style="font-weight: bold; margin-bottom: 10px;">ITEM SEWA:</div>
            <?php foreach ($items as $item): ?>
                <div class="item-row">
                    <div class="item-name"><?= htmlspecialchars($item['nama_barang']) ?></div>
                    <div class="item-detail">
                        <span><?= $item['qty'] ?>x Rp <?= number_format($item['subtotal']/$item['qty'], 0, ',', '.') ?></span>
                        <span style="font-weight: bold;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- TOTAL -->
        <div class="total-section">
            <div class="total-row">
                <span>TOTAL SEWA:</span>
                <span>Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></span>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <p>Terima kasih telah menyewa!</p>
            <p>Mohon jaga barang sewa dengan baik</p>
            <p style="margin-top: 10px;">Tanggal cetak: <?= date('d-m-Y H:i:s') ?></p>
        </div>
    </div>
    
    <div class="button-group no-print">
        <button onclick="window.print()">🖨️ Cetak</button>
        <a href="index.php" class="btn-secondary" style="text-decoration: none;">← Kembali</a>
    </div>
</body>
</html>
