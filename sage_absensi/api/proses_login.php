<?php
// 1. Panggil koneksi database
// (Ibarat petugas mengambil buku daftar penumpang)
include 'db_connect.php';

// 2. Cek apakah data dikirim lewat tombol "Login" (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Tangkap data yang diketik user di form
    $email = $_POST['email'];
    $password_input = $_POST['password']; // Misal: "admin123"

    // 3. Cari di Database: "Ada gak orang dengan email ini?"
    $sql = "SELECT id_staff, nama_lengkap, password_hash, peran FROM staff WHERE email = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // 4. Jika Email Ditemukan (Ada 1 baris data)
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc(); // Ambil datanya jadikan array
        
        // 5. Cek Password: Cocokkan password ketikan user dengan sandi acak di database
        // password_verify() adalah fungsi php untuk mengecek hash
        if (password_verify($password_input, $user['password_hash'])) { 
            
            // --- LOGIN SUKSES! ---
            
            // 6. Buat "Kartu Akses" (SESSION)
            // Kita simpan data ini di browser biar sistem ingat siapa yang login
            $_SESSION['id_staff'] = $user['id_staff'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['peran'] = $user['peran']; // Penting: 'staff' atau 'admin'

            // 7. Arahkan ke halaman yang sesuai (Redirect)
            if ($user['peran'] == 'admin') {
                // Jika dia bos, kirim ke folder admin
                header('Location: ../admin/index.php');
            } else {
                // Jika dia staff biasa, kirim ke dashboard biasa
                header('Location: ../dashboard.php');
            }
            exit;

        } else {
            // Password Salah
            $_SESSION['login_error'] = 'Password salah bos!';
            header('Location: ../index.php'); // Tendang balik ke login
            exit;
        }

    } else {
        // Email Tidak Ditemukan
        $_SESSION['login_error'] = 'Email tidak terdaftar!';
        header('Location: ../index.php'); // Tendang balik ke login
        exit;
    }

} else {
    // Jika orang coba buka file ini langsung tanpa lewat form
    header('Location: ../index.php');
}
?>