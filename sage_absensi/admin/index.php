<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

include '../api/db_connect.php';

if (!isset($_SESSION['id_staff']) || $_SESSION['peran'] != 'admin') {
    header('Location: ../index.php'); exit;
}

$sql = "SELECT absensi.*, staff.nama_lengkap, staff.divisi FROM absensi JOIN staff ON absensi.id_staff = staff.id_staff ORDER BY absensi.tanggal DESC, absensi.jam_masuk DESC";
$result = $koneksi->query($sql);
$kantor = $koneksi->query("SELECT * FROM pengaturan_kantor WHERE id = 1")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard SAGE</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script> window.addEventListener( "pageshow", function ( event ) { if ( event.persisted ) window.location.reload(); }); </script>
</head>
<body>
    <div class="container">
    <header>
            <div style="display:flex; align-items:center;">
                <div class="header-avatar">
                    <?php 
                    // Ambil ID Admin dari session
                    $id_admin = $_SESSION['id_staff'];
                    $q_foto = $koneksi->query("SELECT foto, nama_lengkap FROM staff WHERE id_staff = $id_admin")->fetch_assoc();
                    echo tampilkan_avatar($q_foto['foto'], $q_foto['nama_lengkap']); 
                    ?>
                </div>
                <div class="user-info">
                    <h2>Dashboard Admin</h2>
                    <p>Kelola data & lokasi kantor</p>
                </div>
            </div>

            <div class="header-actions">
                <a href="../profil.php" class="btn-header"><i class="fas fa-user-cog"></i> Profil</a>
                <a href="../logout.php" class="btn-header" style="background:rgba(239,68,68,0.3);"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </header>

        <div class="card">
            <div style="margin-bottom:20px; font-weight:700; font-size:1.1rem;">
                <i class="fas fa-map-marker-alt" style="color:var(--primary);"></i> Pengaturan Lokasi Kantor
            </div>
            <form action="update_lokasi.php" method="POST" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; align-items: end;">
                <div class="form-group" style="margin:0;">
                    <label>Latitude</label>
                    <input type="text" name="latitude" value="<?php echo $kantor['latitude_kantor']; ?>" required>
                </div>
                <div class="form-group" style="margin:0;">
                    <label>Longitude</label>
                    <input type="text" name="longitude" value="<?php echo $kantor['longitude_kantor']; ?>" required>
                </div>
                <div class="form-group" style="margin:0;">
                    <label>Radius (m)</label>
                    <input type="number" name="radius" value="<?php echo $kantor['radius_meter']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary" style="height: 50px;">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </form>
        </div>

        <div class="table-box">
            <div class="table-header" style="justify-content:space-between;">
                <span><i class="fas fa-users" style="color:var(--primary);"></i> Data Kehadiran</span>
                <a href="export_excel.php" class="btn btn-success" style="width:auto; padding:8px 16px; font-size:0.9rem;">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
            </div>
            
            <div class="responsive-table">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['tanggal']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['divisi']); ?></td>
                            <td><span class="badge success"><?php echo $row['jam_masuk']; ?></span></td>
                            <td><?php echo ($row['jam_pulang']) ? '<span class="badge success">'.$row['jam_pulang'].'</span>' : '-'; ?></td>
                            <td>
                                <a href="http://maps.google.com/maps?q=<?php echo $row['latitude_masuk']; ?>,<?php echo $row['longitude_masuk']; ?>" target="_blank" style="color:var(--primary); font-weight:600;">
                                    <i class="fas fa-map-marked-alt"></i> Cek
                                </a>
                            </td>
                            <td><?php echo ($row['jam_pulang']) ? '<i class="fas fa-check" style="color:var(--success);"></i>' : '<i class="fas fa-hourglass-half" style="color:var(--warning);"></i>'; ?></td>
                        </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="7" style="text-align:center; padding:20px;">Data kosong.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>