<?php
include 'api/db_connect.php';
if (isset($_SESSION['id_staff'])) {
    header('Location: ' . ($_SESSION['peran'] == 'admin' ? 'admin/index.php' : 'dashboard.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SAGE</title>
    
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-clock"></i>
                <h2>E-Absensi SAGE</h2>
                <p>Silakan masuk untuk memulai presensi</p>
            </div>

            <?php if (isset($_SESSION['login_error'])): ?>
                <div class="alert alert-danger" style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:10px; margin-bottom:20px;">
                    <?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?>
                </div>
            <?php endif; ?>

            <div style="display:flex; justify-content:center; margin-bottom:20px;">
                <div id="g_id_onload"
                     data-client_id="592728364700-1iuv6ami6vf8f07a5vq4g8gterdme1q7.apps.googleusercontent.com"
                     data-context="signin"
                     data-ux_mode="popup"
                     data-callback="handleCredentialResponse"
                     data-auto_prompt="false">
                </div>
                <div class="g_id_signin"
                     data-type="standard"
                     data-shape="pill"
                     data-theme="outline"
                     data-text="signin_with"
                     data-size="large"
                     data-logo_alignment="left"
                     data-width="300">
                </div>
            </div>

            <div class="divider"><span>ATAU LOGIN MANUAL</span></div>

            <form action="api/proses_login.php" method="POST">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="******" required>
                </div>
                <button type="submit" class="btn btn-primary">MASUK SEKARANG</button>
            </form>

            <div style="margin-top: 25px; font-size: 0.9rem;">
                Belum punya akun? <a href="register.php" style="color: var(--primary); font-weight: 600;">Daftar disini</a>
            </div>
        </div>
    </div>

    <script>
        function handleCredentialResponse(response) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'api/proses_google_login.php';
            const hiddenField = document.createElement('input');
            hiddenField.type = 'hidden';
            hiddenField.name = 'credential';
            hiddenField.value = response.credential;
            form.appendChild(hiddenField);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>