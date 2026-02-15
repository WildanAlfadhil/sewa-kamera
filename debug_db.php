<?php
session_start();
require_once 'lib/functions.php';
require_once 'lib/auth.php';
require_once 'config/database.php';

// Get table structure
$result = mysqli_query($connection, "DESCRIBE `onderdil`");

if ($result) {
    echo "<h2>Struktur Tabel Onderdil:</h2>";
    echo "<pre>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo print_r($row, true);
    }
    echo "</pre>";
    
    // Try to fetch data
    $data = mysqli_query($connection, "SELECT * FROM `onderdil` LIMIT 1");
    if ($data) {
        echo "<h2>Sample Data:</h2>";
        $row = mysqli_fetch_assoc($data);
        if ($row) {
            echo "<pre>";
            print_r($row);
            echo "</pre>";
        } else {
            echo "Tabel kosong";
        }
    }
} else {
    echo "Error: " . mysqli_error($connection);
}
?>
