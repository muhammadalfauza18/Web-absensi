<?php
include 'db_connect.php';

if (!isset($_SESSION['id_staff'])) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_staff = $_SESSION['id_staff'];
    $nama = $_POST['nama'];
    
    // 1. Update Nama
    $stmt = $koneksi->prepare("UPDATE staff SET nama_lengkap = ? WHERE id_staff = ?");
    $stmt->bind_param('si', $nama, $id_staff);
    $stmt->execute();
    $_SESSION['nama_lengkap'] = $nama; // Update session

    // 2. Update Foto Profil (Jika ada upload)
    if (isset($_FILES['foto_upload']) && $_FILES['foto_upload']['error'] == 0) {
        $target_dir = "../uploads/profiles/";
        $file_extension = strtolower(pathinfo($_FILES["foto_upload"]["name"], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png'];

        // Validasi Tipe File
        if (in_array($file_extension, $allowed_types)) {
            // Validasi Ukuran (Max 2MB)
            if ($_FILES["foto_upload"]["size"] <= 2000000) {
                // Nama file unik: ID_TIMESTAMP.jpg
                $new_filename = $id_staff . '_' . time() . '.' . $file_extension;
                $target_file = $target_dir . $new_filename;
                
                // Pindahkan file
                if (move_uploaded_file($_FILES["foto_upload"]["tmp_name"], $target_file)) {
                    // Simpan path ke database (path relatif dari root)
                    $db_path = "uploads/profiles/" . $new_filename;
                    $stmt_foto = $koneksi->prepare("UPDATE staff SET foto = ? WHERE id_staff = ?");
                    $stmt_foto->bind_param('si', $db_path, $id_staff);
                    $stmt_foto->execute();
                }
            } else {
                $_SESSION['info_error'] = "Ukuran file terlalu besar (Max 2MB).";
            }
        } else {
            $_SESSION['info_error'] = "Format file harus JPG, JPEG, atau PNG.";
        }
    }

    // 3. Update Password (Opsional)
    $password_baru = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if (!empty($password_baru)) {
        if ($password_baru === $konfirmasi_password) {
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt_pass = $koneksi->prepare("UPDATE staff SET password_hash = ? WHERE id_staff = ?");
            $stmt_pass->bind_param('si', $password_hash, $id_staff);
            $stmt_pass->execute();
            $_SESSION['info_sukses'] = "Profil dan Password berhasil diperbarui!";
        } else {
            $_SESSION['info_error'] = "Konfirmasi password tidak cocok!";
            header('Location: ../profil.php');
            exit;
        }
    } else {
        if (!isset($_SESSION['info_error'])) {
            $_SESSION['info_sukses'] = "Profil berhasil diperbarui!";
        }
    }

    header('Location: ../profil.php');
    exit;
}
?>