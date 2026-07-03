<?php
include '../api/db_connect.php';

// Cek Admin
if (!isset($_SESSION['id_staff']) || $_SESSION['peran'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lat = $_POST['latitude'];
    $long = $_POST['longitude'];
    $rad = $_POST['radius'];

    $sql = "UPDATE pengaturan_kantor SET latitude_kantor=?, longitude_kantor=?, radius_meter=? WHERE id=1";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param('ssi', $lat, $long, $rad);
    
    if ($stmt->execute()) {
        // Refresh halaman
        header('Location: index.php');
    } else {
        echo "Gagal update: " . $koneksi->error;
    }
}
?>