<?php
include 'db_connect.php';

if (isset($_POST['credential'])) {
    $token = $_POST['credential'];
    $url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $token;
    $json = file_get_contents($url);
    $data = json_decode($json, true);

    if (isset($data['email'])) {
        $email = $data['email'];
        $nama = $data['name'];
        $foto = $data['picture']; // AMBIL FOTO GOOGLE

        $sql = "SELECT * FROM staff WHERE email = ?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // User Lama: Update Foto Profilnya biar terbaru
            $user = $result->fetch_assoc();
            
            // Update foto di database
            $stmt_update = $koneksi->prepare("UPDATE staff SET foto = ? WHERE id_staff = ?");
            $stmt_update->bind_param('si', $foto, $user['id_staff']);
            $stmt_update->execute();

            $_SESSION['id_staff'] = $user['id_staff'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['peran'] = $user['peran'];
            $_SESSION['foto'] = $foto; // Simpan di session

        } else {
            // User Baru
            $password_random = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
            $divisi_default = "Lainnya";

            // Simpan dengan Foto
            $sql_insert = "INSERT INTO staff (nama_lengkap, email, password_hash, divisi, peran, foto) VALUES (?, ?, ?, ?, 'staff', ?)";
            $stmt_insert = $koneksi->prepare($sql_insert);
            $stmt_insert->bind_param('sssss', $nama, $email, $password_random, $divisi_default, $foto);
            
            if ($stmt_insert->execute()) {
                $new_id = $stmt_insert->insert_id;
                $_SESSION['id_staff'] = $new_id;
                $_SESSION['nama_lengkap'] = $nama;
                $_SESSION['peran'] = 'staff';
                $_SESSION['foto'] = $foto;
            } else {
                $_SESSION['login_error'] = "Gagal daftar.";
                header('Location: ../index.php');
                exit;
            }
        }

        if ($_SESSION['peran'] == 'admin') {
            header('Location: ../admin/index.php');
        } else {
            header('Location: ../dashboard.php');
        }
        exit;

    } else {
        $_SESSION['login_error'] = "Token Google invalid.";
        header('Location: ../index.php'); exit;
    }
} else {
    header('Location: ../index.php');
}
?>