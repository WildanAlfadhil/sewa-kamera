<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('penjualan');
require_once '../config/database.php';
$id = (int) ($_GET['id'] ?? 0);
$master_id = (int) ($_GET['master_id'] ?? 0);
if ($id) {
    $stmt = mysqli_prepare($connection, "DELETE FROM `detail_penjualan` WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
$detail_fk_field = (mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'penjualan_id'")) > 0)
    ? 'penjualan_id'
    : ((mysqli_num_rows(mysqli_query($connection, "SHOW COLUMNS FROM `detail_penjualan` LIKE 'id_penjualan'")) > 0) ? 'id_penjualan' : 'penjualan_id');

$success = updateMasterTotalFromDetail(
    $connection,
    'detail_penjualan',
    'subtotal',
    $detail_fk_field,
    'penjualan',
    'id',
    'total_bayar',
    $master_id
);
redirect('penjualan/detail.php?id=' . $master_id);
?>
