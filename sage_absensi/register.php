<?php
include 'api/db_connect.php';
if (isset($_SESSION['id_staff'])) { header('Location: dashboard.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun Baru - SAGE</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-user-plus"></i>
                <h2>Registrasi Staff</h2>
                <p>Lengkapi data diri Anda untuk mendaftar</p>
            </div>

            <?php if (isset($_SESSION['register_error'])): ?>
                <div class="alert alert-danger" style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:10px; margin-bottom:20px;">
                    <?php echo $_SESSION['register_error']; unset($_SESSION['register_error']); ?>
                </div>
            <?php endif; ?>

            <form action="api/proses_register.php" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Contoh: Budi Santoso" required>
                </div>
                
                <div class="form-group">
                    <label>Email Kantor</label>
                    <input type="email" name="email" placeholder="nama@perkumpulanelang.org" required>
                </div>

                <div class="form-group">
                    <label>Divisi</label>
                    <select name="divisi">
                        <option value="Program">Program</option>
                        <option value="Keuangan">Keuangan</option>
                        <option value="HRD/GA">HRD/GA</option>
                        <option value="Media">Media & Komunikasi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Buat password baru" required>
                </div>

                <button type="submit" class="btn btn-success">
                    DAFTAR SEKARANG <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div style="margin-top: 20px;">
                <p>Sudah punya akun? <a href="index.php" style="color: var(--primary); font-weight: 600;">Login di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>