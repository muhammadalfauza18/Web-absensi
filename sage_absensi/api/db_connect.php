<?php
date_default_timezone_set('Asia/Jakarta');

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'db_sage_absensi';
$DB_PORT = 3307;

$koneksi = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if ($koneksi->connect_error) {
    die("Koneksi Gagal: " . $koneksi->connect_error);
}

session_start();

// --- FUNGSI PINTAR AVATAR ---
function tampilkan_avatar($foto, $nama) {
    if (!empty($foto)) {
        // Jika ada foto (dari Google)
        return '<img src="'.$foto.'" class="avatar-img">';
    } else {
        // Jika tidak ada foto, buat Inisial (Misal: Budi Santoso -> BS)
        $words = explode(" ", $nama);
        $acronym = "";
        foreach ($words as $w) {
            $acronym .= mb_substr($w, 0, 1);
        }
        $acronym = strtoupper(substr($acronym, 0, 2)); // Ambil max 2 huruf
        return '<div class="avatar-initial">'.$acronym.'</div>';
    }
}

// Header Anti-Cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>