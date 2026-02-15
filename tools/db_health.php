<?php
// Simple DB health-check for this project
// Usage: open in browser http://localhost/GALIH/sewakamera/tools/db_health.php

require_once __DIR__ . '/../config/database.php';
header('Content-Type: text/plain');

$requiredTables = [
    'transaksi' => ['kode_transaksi','pelanggan_id','tgl_sewa','tgl_kembali','total','status'],
    'detail_transaksi' => ['transaksi_id','jenis','barang_id','qty','harga','subtotal'],
    'pelanggan' => ['id','nama'],
    'kamera' => ['id','nama_kamera'],
    'lensa' => ['id','nama_lensa']
];

$out = [];
// Connection check
if (!isset($connection) || !$connection) {
    echo "DB Connection: FAILED\n";
    echo "mysqli_connect_error: " . mysqli_connect_error() . "\n";
    exit(1);
}
$out[] = "DB Connection: OK";
$out[] = "Database: " . (defined('DB_NAME') ? DB_NAME : ($_ENV['DB_NAME'] ?? 'unknown'));

foreach ($requiredTables as $table => $cols) {
    $res = mysqli_query($connection, "SHOW TABLES LIKE '" . mysqli_real_escape_string($connection, $table) . "'");
    if (!$res) {
        $out[] = "Table check `$table`: QUERY FAILED - " . mysqli_error($connection);
        continue;
    }
    if (mysqli_num_rows($res) === 0) {
        $out[] = "Table `$table`: MISSING";
        continue;
    }
    $out[] = "Table `$table`: FOUND";

    // check columns
    $missing = [];
    foreach ($cols as $c) {
        $cres = mysqli_query($connection, "SHOW COLUMNS FROM `$table` LIKE '" . mysqli_real_escape_string($connection, $c) . "'");
        if (!$cres || mysqli_num_rows($cres) === 0) {
            $missing[] = $c;
        }
    }
    if (!empty($missing)) {
        $out[] = "  Missing columns in $table: " . implode(', ', $missing);
    } else {
        $out[] = "  Columns OK";
    }
}

$out[] = "\nHints:\n - If tables are missing, run db_fix_transaksi.sql in project root against the `db_kamera` database.\n - phpMyAdmin: open DB -> Import or SQL tab -> paste/choose file.\n - CLI: mysql -u root -p db_kamera < db_fix_transaksi.sql\n";

echo implode("\n", $out);

?>