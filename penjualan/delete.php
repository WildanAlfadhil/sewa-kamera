<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

header('Content-Type: application/json');

requireAuth();
requireModuleAccess('penjualan');
require_once '../config/database.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = mysqli_prepare($connection, "DELETE FROM `penjualan` WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Penjualan berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($connection)]);
    }
    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
}
?>
