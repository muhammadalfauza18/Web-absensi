<?php
include 'db_connect.php';
include 'fungsi_jarak.php';

// Pastikan staff sudah login
if (!isset($_SESSION['id_staff'])) {
    echo json_encode(['status' => 'error', 'message' => 'Anda harus login dulu!']);
    exit;
}

// 1. AMBIL DATA DARI JAVASCRIPT (FRONTEND)
$id_staff = $_SESSION['id_staff'];
$latitude_staff = $_POST['latitude'];
$longitude_staff = $_POST['longitude'];

// 2. AMBIL PENGATURAN KANTOR DARI DATABASE
$sql_kantor = "SELECT latitude_kantor, longitude_kantor, radius_meter FROM pengaturan_kantor WHERE id = 1";
$result_kantor = $koneksi->query($sql_kantor);
$kantor = $result_kantor->fetch_assoc();

$lat_kantor = $kantor['latitude_kantor'];
$lon_kantor = $kantor['longitude_kantor'];
$radius_izin = $kantor['radius_meter'];

// 3. HITUNG JARAK (VALIDASI GEOFENCING) [cite: 245, 262]
$jarak = hitungJarak($latitude_staff, $longitude_staff, $lat_kantor, $lon_kantor);

// 4. LOGIKA INTI: CEK JARAK
if ($jarak > $radius_izin) {
    // Jika di luar radius
    echo json_encode([
        'status' => 'error', 
        'message' => 'Absensi Gagal! Anda berada ' . round($jarak) . ' meter di luar radius kantor.'
    ]);
    exit;
}

// 5. LOGIKA INTI: GUNAKAN JAM SERVER (ANTI-CULAS) [cite: 248, 263]
// Jika lolos cek jarak, baru kita proses jamnya
$tanggal_hari_ini = date('Y-m-d');
// 'NOW()' adalah fungsi SQL yang mengambil JAM SERVER saat ini.
$jam_server = date('H:i:s'); 

// Cek apakah staff sudah absen masuk hari ini?
$sql_cek = "SELECT * FROM absensi WHERE id_staff = ? AND tanggal = ?";
$stmt_cek = $koneksi->prepare($sql_cek);
$stmt_cek->bind_param('is', $id_staff, $tanggal_hari_ini);
$stmt_cek->execute();
$result_cek = $stmt_cek->get_result();

if ($result_cek->num_rows == 0) {
    // BELUM ABSEN MASUK
    // Lakukan INSERT (Absen Masuk)
    $sql_insert = "INSERT INTO absensi (id_staff, tanggal, jam_masuk, latitude_masuk, longitude_masuk) 
                   VALUES (?, ?, ?, ?, ?)";
    $stmt_insert = $koneksi->prepare($sql_insert);
    $stmt_insert->bind_param('issss', $id_staff, $tanggal_hari_ini, $jam_server, $latitude_staff, $longitude_staff);
    $stmt_insert->execute();
    
    echo json_encode([
        'status' => 'success', 
        'message' => 'Absen MASUK berhasil dicatat pada jam ' . $jam_server
    ]);

} else {
    // SUDAH ABSEN MASUK, cek apakah mau absen pulang
    $data_absen = $result_cek->fetch_assoc();
    if ($data_absen['jam_pulang'] == NULL) {
        // Lakukan UPDATE (Absen Pulang)
        $sql_update = "UPDATE absensi SET jam_pulang = ?, latitude_pulang = ?, longitude_pulang = ? 
                       WHERE id_absen = ?";
        $stmt_update = $koneksi->prepare($sql_update);
        $stmt_update->bind_param('sssi', $jam_server, $latitude_staff, $longitude_staff, $data_absen['id_absen']);
        $stmt_update->execute();
        
        echo json_encode([
            'status' => 'success', 
            'message' => 'Absen PULANG berhasil dicatat pada jam ' . $jam_server
        ]);
    } else {
        // SUDAH ABSEN MASUK DAN PULANG
        echo json_encode([
            'status' => 'info', 
            'message' => 'Anda sudah menyelesaikan absensi hari ini.'
        ]);
    }
}

$koneksi->close();
?>