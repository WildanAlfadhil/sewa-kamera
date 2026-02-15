<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('transaksi');

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);
$transaksi_id = (int)($_GET['transaksi_id'] ?? 0);

if ($id === 0 || $transaksi_id === 0) {
    redirect('../transaksi/index.php');
}

$query = "DELETE FROM detail_transaksi WHERE id = $id";

if (mysqli_query($connection, $query)) {
    // Update total transaksi
    $total_query = "SELECT SUM(subtotal) as total FROM detail_transaksi WHERE transaksi_id = $transaksi_id";
    $total = mysqli_fetch_assoc(mysqli_query($connection, $total_query))['total'] ?? 0;
    mysqli_query($connection, "UPDATE transaksi SET total = $total WHERE id = $transaksi_id");
    
    redirect('../transaksi/detail.php?id=' . $transaksi_id);
} else {
    showAlert('Error: ' . mysqli_error($connection), 'danger');
    redirect('../transaksi/detail.php?id=' . $transaksi_id);
}
?>
