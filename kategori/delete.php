<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

header('Content-Type: application/json');

requireAuth();
requireModuleAccess('kategori');

require_once '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id === 0) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

$query = "DELETE FROM kategori WHERE id = $id";

if (mysqli_query($connection, $query)) {
    echo json_encode(['success' => true, 'message' => 'Kategori berhasil dihapus']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . mysqli_error($connection)]);
}
?>
