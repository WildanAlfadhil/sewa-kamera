<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$result = mysqli_query($connection, "SELECT id, nama_kamera, merk, harga_sewa FROM kamera WHERE kondisi='baik' AND stok > 0 ORDER BY nama_kamera ASC");

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
