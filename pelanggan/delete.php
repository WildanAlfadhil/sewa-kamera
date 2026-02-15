<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

header('Content-Type: application/json');

requireAuth();
requireModuleAccess('pelanggan');

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id === 0) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

// Mulai transaction untuk cascading delete yang aman
mysqli_query($connection, "SET FOREIGN_KEY_CHECKS=0");

// Hapus detail transaksi yang terkait dengan pelanggan ini
$deleteDetailQuery = "DELETE dt FROM detail_transaksi dt 
                     INNER JOIN transaksi t ON dt.transaksi_id = t.id 
                     WHERE t.pelanggan_id = $id";
mysqli_query($connection, $deleteDetailQuery);

// Hapus transaksi yang terkait dengan pelanggan ini
$deleteTransaksiQuery = "DELETE FROM transaksi WHERE pelanggan_id = $id";
mysqli_query($connection, $deleteTransaksiQuery);

// Hapus pelanggan
$query = "DELETE FROM pelanggan WHERE id = $id";

if (mysqli_query($connection, $query)) {
    mysqli_query($connection, "SET FOREIGN_KEY_CHECKS=1");
    echo json_encode(['success' => true, 'message' => 'Pelanggan dan riwayat transaksinya berhasil dihapus']);
} else {
    mysqli_query($connection, "SET FOREIGN_KEY_CHECKS=1");
    echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($connection)]);
}
?>
