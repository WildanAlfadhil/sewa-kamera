<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$result = mysqli_query($connection, "SELECT id, nama_lensa, merk, harga_sewa FROM lensa WHERE kondisi='baik' AND stok > 0 ORDER BY nama_lensa ASC");

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
