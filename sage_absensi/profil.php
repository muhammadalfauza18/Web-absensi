<?php
include 'api/db_connect.php';

// Anti-cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['id_staff'])) { header('Location: index.php'); exit; }

$id_staff = $_SESSION['id_staff'];
$stmt = $koneksi->prepare("SELECT * FROM staff WHERE id_staff = ?");
$stmt->bind_param('i', $id_staff);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Logic tombol kembali
$link_kembali = ($_SESSION['peran'] == 'admin') ? 'admin/index.php' : 'dashboard.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - SAGE</title>
    
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* CSS Tambahan untuk Tombol Kamera Upload (Tidak berubah dari sebelumnya) */
        .upload-btn-wrapper {
            position: absolute;
            bottom: 0;
            right: 0;
            background: var(--primary);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid white;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .upload-btn-wrapper:hover { background: var(--primary-dark); transform: scale(1.1); }
        .upload-btn-wrapper i { color: white; font-size: 0.9rem; }
        /* Sembunyikan input file asli */
        #fileInput { display: none; }

        /* Card khusus untuk profil, tambahkan sedikit margin bawah */
        .profile-card { margin-bottom: 25px; }
    </style>
</head>
<body>

    <div class="container container-center">
        <div class="profile-card max-600 card" style="padding: 0; overflow: visible;">
            
            <form action="api/update_profil.php" method="POST" enctype="multipart/form-data">
                
                <div class="card-header-profil">
                    <a href="<?php echo $link_kembali; ?>" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                    
                    <div class="avatar-wrapper">
                        <?php if (!empty($user['foto'])): ?>
                            <img id="profilePreview" src="<?php echo htmlspecialchars($user['foto']); ?>" alt="Foto Profil" class="profile-image">
                        <?php else: ?>
                            <div id="profilePreview" class="avatar-icon"><i class="fas fa-user"></i></div>
                        <?php endif; ?>

                        <label for="fileInput" class="upload-btn-wrapper" title="Ganti Foto">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input type="file" id="fileInput" name="foto_upload" accept="image/jpeg, image/png" onchange="previewImage(this)">
                    </div>
                </div>

                <div class="profile-meta">
                    <h2><?php echo htmlspecialchars($user['nama_lengkap']); ?></h2>
                    <p><?php echo htmlspecialchars($user['divisi']); ?></p>
                </div>

                <div class="card-body">
                    
                    <?php if (isset($_SESSION['info_sukses'])): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $_SESSION['info_sukses']; unset($_SESSION['info_sukses']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['info_error'])): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> <?php echo $_SESSION['info_error']; unset($_SESSION['info_error']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> Nama Lengkap</label>
                        <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email (Terkunci)</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="background-color: #f1f3f5; cursor: not-allowed;">
                    </div>

                    <div class="divider">
                        <span class="divider-text">GANTI PASSWORD (OPSIONAL)</span>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Password Baru</label>
                        <input type="password" name="password" placeholder="Biarkan kosong jika tidak diganti">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-check-double"></i> Ulangi Password</label>
                        <input type="password" name="konfirmasi_password" placeholder="Konfirmasi password baru">
                    </div>

                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> SIMPAN PERUBAHAN
                    </button>
                    
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const avatarWrapper = document.querySelector('.avatar-wrapper');
                    let previewElement = document.getElementById('profilePreview');

                    if (!previewElement || previewElement.tagName === 'DIV') {
                        // Jika sebelumnya ikon atau elemen div lain, hapus dan ganti dengan img
                        if (previewElement) {
                            previewElement.remove();
                        }
                        previewElement = document.createElement('img');
                        previewElement.id = 'profilePreview';
                        previewElement.className = 'profile-image'; // Tambahkan class ini
                        avatarWrapper.prepend(previewElement); // Tambahkan img di awal wrapper
                    }
                    
                    previewElement.src = e.target.result;
                    // CSS di style.css sudah mengatur ukuran dan object-fit
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>
</html>