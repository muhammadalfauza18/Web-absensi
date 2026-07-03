<?php
include '../api/db_connect.php';

// Cek Admin
if (!isset($_SESSION['id_staff']) || $_SESSION['peran'] != 'admin') {
    header('Location: ../index.php');
    exit;
}

// Nama file saat didownload
$filename = "Laporan_Absensi_SAGE_" . date('Ymd') . ".xls";

// Header agar browser mengenali ini sebagai file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

// Ambil data
$sql = "SELECT absensi.tanggal, staff.nama_lengkap, staff.divisi, absensi.jam_masuk, absensi.jam_pulang 
        FROM absensi 
        JOIN staff ON absensi.id_staff = staff.id_staff 
        ORDER BY absensi.tanggal DESC, absensi.jam_masuk DESC";
$result = $koneksi->query($sql);

// Membuat Judul Kolom (Header Tabel)
echo "TANGGAL\tNAMA PEGAWAI\tDIVISI\tJAM MASUK\tJAM PULANG\tSTATUS\n";

// Isi Data
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $status = ($row['jam_pulang']) ? "Lengkap" : "Belum Pulang";
        
// Mengubah jadi format: 18/11/2025
echo date("d/m/Y", strtotime($row['tanggal'])) . "\t";
        echo $row['nama_lengkap'] . "\t";
        echo $row['divisi'] . "\t";
        echo $row['jam_masuk'] . "\t";
        echo ($row['jam_pulang'] ? $row['jam_pulang'] : "-") . "\t";
        echo $status . "\n";
    }
}
?>