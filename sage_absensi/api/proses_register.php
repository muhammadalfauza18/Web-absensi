<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $divisi = $_POST['divisi'];
    $password_plain = $_POST['password'];

    // 1. VALIDASI DOMAIN EMAIL (OPSIONAL)
    // Jika Anda ingin mewajibkan email harus "@perkumpulanelang.org", nyalakan kode ini:
    /*
    if (!str_ends_with($email, '@perkumpulanelang.org')) {
        $_SESSION['register_error'] = "Maaf, wajib menggunakan email kantor (@perkumpulanelang.org)";
        header('Location: ../register.php');
        exit;
    }
    */

    // 2. CEK APAKAH EMAIL SUDAH ADA?
    $cek_sql = "SELECT id_staff FROM staff WHERE email = ?";
    $stmt_cek = $koneksi->prepare($cek_sql);
    $stmt_cek->bind_param('s', $email);
    $stmt_cek->execute();
    if ($stmt_cek->get_result()->num_rows > 0) {
        $_SESSION['register_error'] = "Email tersebut sudah terdaftar!";
        header('Location: ../register.php');
        exit;
    }

    // 3. ENKRIPSI PASSWORD (HASHING)
    // Ini membuat password aman seperti 'admin123' yang kita buat sebelumnya
    $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

    // 4. SIMPAN KE DATABASE
    // Peran otomatis di-set jadi 'staff' agar aman.
    $sql_insert = "INSERT INTO staff (nama_lengkap, email, password_hash, divisi, peran) VALUES (?, ?, ?, ?, 'staff')";
    $stmt_insert = $koneksi->prepare($sql_insert);
    $stmt_insert->bind_param('ssss', $nama, $email, $password_hash, $divisi);

    if ($stmt_insert->execute()) {
        // BERHASIL
        $_SESSION['login_error'] = "Registrasi berhasil! Silakan login."; // Tampilkan pesan sukses di halaman login
        header('Location: ../index.php');
    } else {
        // GAGAL
        $_SESSION['register_error'] = "Terjadi kesalahan sistem: " . $koneksi->error;
        header('Location: ../register.php');
    }

} else {
    header('Location: ../register.php');
}
?>