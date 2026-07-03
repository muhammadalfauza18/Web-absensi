<?php
include 'api/db_connect.php';

// Anti-cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['id_staff'])) { header('Location: index.php'); exit; }

// === TAMBAHAN: CEK APAKAH ADMIN? ===
// Jika Admin nyasar ke sini, lempar ke halaman Admin
if ($_SESSION['peran'] == 'admin') {
    header('Location: admin/index.php');
    exit;
}
// ===================================

$id_staff = $_SESSION['id_staff'];
$nama_staff = $_SESSION['nama_lengkap'];
$divisi_staff = $_SESSION['divisi'] ?? 'Staff';
$tanggal_hari_ini = date('Y-m-d');
$bulan_ini = date('m');

// Data Harian
$stmt = $koneksi->prepare("SELECT * FROM absensi WHERE id_staff = ? AND tanggal = ?");
$stmt->bind_param('is', $id_staff, $tanggal_hari_ini);
$stmt->execute();
$data_today = $stmt->get_result()->fetch_assoc();

// Statistik
$stmt_stats = $koneksi->prepare("SELECT COUNT(*) as total_hadir FROM absensi WHERE id_staff = ? AND MONTH(tanggal) = ?");
$stmt_stats->bind_param('is', $id_staff, $bulan_ini);
$stmt_stats->execute();
$total_hadir = $stmt_stats->get_result()->fetch_assoc()['total_hadir'];

// Logika Tampilan
$konten_utama = "";
if ($data_today) {
    if ($data_today['jam_masuk'] && $data_today['jam_pulang'] == NULL) {
        $konten_utama = '
        <button id="tombolAbsen" class="btn-absen">
            <i class="fas fa-sign-out-alt"></i><span>ABSEN<br>PULANG</span>
        </button>';
    } else {
        $konten_utama = '
        <div class="success-box">
            <i class="fas fa-check-circle"></i>
            <h3>Absensi Selesai!</h3>
            <p>Terima kasih untuk hari ini.</p>
            <div style="margin-top:15px; font-weight:bold; display:flex; justify-content:space-between;">
                <span>Masuk: '.$data_today['jam_masuk'].'</span>
                <span>Pulang: '.$data_today['jam_pulang'].'</span>
            </div>
        </div>';
    }
} else {
    $konten_utama = '
    <button id="tombolAbsen" class="btn-absen">
        <i class="fas fa-fingerprint"></i><span>ABSEN<br>MASUK</span>
    </button>';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SAGE</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script> window.onpageshow = function(event) { if (event.persisted) window.location.reload(); }; </script>
</head>
<body>

    <div class="container">
    <header>
            <div style="display:flex; align-items:center;">
                <div class="header-avatar">
                    <?php 
                    // Ambil foto terbaru dari DB (biar realtime)
                    $q_foto = $koneksi->query("SELECT foto FROM staff WHERE id_staff = $id_staff")->fetch_assoc();
                    echo tampilkan_avatar($q_foto['foto'], $nama_staff); 
                    ?>
                </div>
                
                <div class="user-info">
                    <h2>Halo, <?php echo htmlspecialchars($nama_staff); ?> 👋</h2>
                    <p><?php echo $divisi_staff; ?> | Perusahaan Saya</p>
                </div>
            </div>
            
            <div class="header-actions">
                <a href="profil.php" class="btn-header"><i class="fas fa-user-cog"></i> Profil</a>
                <a href="logout.php" class="btn-header" style="background:rgba(239,68,68,0.3);"><i class="fas fa-power-off"></i> Keluar</a>
            </div>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon-box blue"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-text"><h4>Kehadiran Bulan Ini</h4><h3><?php echo $total_hadir; ?> Hari</h3></div>
            </div>
            <div class="stat-card">
                <div class="icon-box purple"><i class="fas fa-clock"></i></div>
                <div class="stat-text"><h4>Jam Masuk Hari Ini</h4><h3><?php echo $data_today['jam_masuk'] ?? '--:--'; ?></h3></div>
            </div>
        </div>

        <div class="main-section">
            <div class="clock-time" id="jamDigital">00:00:00</div>
            <div class="clock-date"><?php echo date('l, d F Y'); ?></div>
            
            <div class="action-area"><?php echo $konten_utama; ?></div>
            <div id="statusAbsen" style="margin-top: 25px; font-weight: 600;"></div>
        </div>

        <div class="table-box">
            <div class="table-header"><i class="fas fa-history" style="margin-right:10px; color:var(--primary);"></i> Riwayat 5 Hari Terakhir</div>
            <div class="responsive-table">
                <table>
                    <thead><tr><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php 
                        $stmt_hist = $koneksi->prepare("SELECT * FROM absensi WHERE id_staff = ? ORDER BY tanggal DESC LIMIT 5");
                        $stmt_hist->bind_param('i', $id_staff);
                        $stmt_hist->execute();
                        $res_hist = $stmt_hist->get_result();
                        
                        if ($res_hist->num_rows > 0): while($row = $res_hist->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                            <td><?php echo $row['jam_masuk']; ?></td>
                            <td><?php echo $row['jam_pulang'] ?? '-'; ?></td>
                            <td><?php echo ($row['jam_pulang']) ? '<span class="badge success">Lengkap</span>' : '<span class="badge warning">Belum</span>'; ?></td>
                        </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="4" style="text-align:center; padding:20px; color:#999;">Belum ada data.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        setInterval(() => {
            document.getElementById('jamDigital').innerText = new Date().toLocaleTimeString('id-ID', { hour12: false });
        }, 1000);
    </script>
</body>
</html>