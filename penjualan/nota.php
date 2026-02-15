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
if (!$id) {
    die('ID penjualan tidak valid.');
}

$stmt = mysqli_prepare($connection, "SELECT * FROM `penjualan` WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$penjualan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$penjualan) {
    die('Penjualan tidak ditemukan.');
}

// Determine FK field
$detail_fk_field = null;
if (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'penjualan_id'")) > 0) {
    $detail_fk_field = 'penjualan_id';
} elseif (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'id_penjualan'")) > 0) {
    $detail_fk_field = 'id_penjualan';
}

$details = [];
if ($detail_fk_field) {
    $details_query = mysqli_query($connection, "SELECT dp.*, o.nama_barang, o.kode_barang FROM `detail_penjualan` dp JOIN `onderdil` o ON dp.id_onderdil = o.id WHERE dp.`$detail_fk_field` = $id");
    if ($details_query) {
        while ($detail = mysqli_fetch_assoc($details_query)) {
            $details[] = $detail;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Penjualan #<?= $penjualan['id'] ?></title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            margin: 20px;
            font-size: 12px;
        }
        .nota {
            max-width: 400px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 10px;
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
        }
        .info {
            margin-bottom: 10px;
        }
        .info div {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }
        th {
            background: #f0f0f0;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 10px;
        }
        @media print {
            body { margin: 0; }
            .nota { border: none; max-width: none; }
        }
    </style>
</head>
<body onload="window.print();">
    <div class="nota">
        <div class="header">
            <h1>KASIR ONDERDIL MOTOR</h1>
            <p>Jl. Contoh No. 123, Kota</p>
            <p>Telp: (021) 12345678</p>
        </div>
        
        <div class="info">
            <div><strong>No Faktur:</strong> <?= htmlspecialchars($penjualan['no_faktur']) ?></div>
            <div><strong>Tanggal:</strong> <?= date('d-m-Y H:i', strtotime($penjualan['tanggal'])) ?></div>
            <div><strong>Status:</strong> <?= htmlspecialchars($penjualan['status_bayar'] ?? 'PENDING') ?></div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($details as $detail): ?>
                <tr>
                    <td><?= htmlspecialchars($detail['nama_barang'] . ' (' . $detail['kode_barang'] . ')') ?></td>
                    <td><?= htmlspecialchars($detail['qty']) ?></td>
                    <td>Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="total">
            <div><strong>Total: Rp <?= number_format($penjualan['total'], 0, ',', '.') ?></strong></div>
            <div><strong>Bayar: Rp <?= number_format($penjualan['bayar'], 0, ',', '.') ?></strong></div>
            <div><strong>Kembalian: Rp <?= number_format($penjualan['kembalian'], 0, ',', '.') ?></strong></div>
            <?php if (($penjualan['status_bayar'] ?? '') === 'LUNAS'): ?>
            <div><strong>Total Bayar: Rp <?= number_format($penjualan['total_bayar'] ?? $penjualan['total'], 0, ',', '.') ?></strong></div>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p>Terima Kasih Atas Kunjungan Anda</p>
            <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
        </div>
    </div>
</body>
</html>