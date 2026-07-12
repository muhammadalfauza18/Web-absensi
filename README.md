# E-Absensi SAGE

E-Absensi SAGE adalah sistem informasi absensi berbasis web yang dirancang untuk memudahkan proses presensi pegawai/staff dengan memanfaatkan fitur **Geolocation**. Sistem ini memastikan pegawai hanya dapat melakukan absensi (Check-in dan Check-out) ketika mereka berada dalam radius tertentu dari titik koordinat kantor yang telah ditentukan.

## 🚀 Fitur Utama

### 👨‍💼 Fitur Pegawai (Staff)
*   **Login & Registrasi**: Mendukung login manual menggunakan email dan password, serta integrasi **Google Sign-In** untuk kemudahan akses.
*   **Absensi Geolocation**: Presensi masuk (Clock In) dan presensi pulang (Clock Out) dengan deteksi lokasi (Latitude & Longitude) secara *real-time*.
*   **Validasi Radius**: Mencegah absensi jika pegawai berada di luar radius kantor yang telah dikonfigurasi oleh admin.
*   **Dashboard Kehadiran**: Menampilkan riwayat absensi harian.
*   **Manajemen Profil**: Pegawai dapat memperbarui data diri dan mengunggah foto profil.

### 👑 Fitur Administrator (Admin)
*   **Dashboard Admin**: Ringkasan data kehadiran seluruh pegawai.
*   **Manajemen Lokasi Kantor**: Mengatur titik koordinat kantor (Latitude, Longitude) dan batas radius area absen (dalam satuan meter).
*   **Laporan Kehadiran**: Memantau riwayat absensi seluruh pegawai.
*   **Export Data**: Mengunduh (export) laporan data absensi ke format **Excel**.

## 🛠️ Teknologi yang Digunakan

*   **Frontend**: HTML5, CSS3, JavaScript (Vanilla), Google Identity Services (Google Sign-In).
*   **Backend**: PHP (Native)
*   **Database**: MySQL / MariaDB

## 📂 Struktur Direktori

```text
sage_absensi/
├── admin/                  # Halaman dan fungsi khusus Administrator
│   ├── export_excel.php    # Fitur export data ke Excel
│   ├── index.php           # Dashboard admin
│   ├── laporan.php         # Halaman laporan presensi
│   └── update_lokasi.php   # Pengaturan koordinat kantor
├── api/                    # Script pemrosesan backend (API)
│   ├── db_connect.php      # Koneksi database
│   ├── fungsi_jarak.php    # Fungsi kalkulasi jarak (Haversine formula)
│   ├── proses_absen.php    # Logika presensi geolocation
│   ├── proses_google_login.php
│   └── ...
├── assets/                 # File statis (CSS, JS, Fonts)
├── uploads/                # Folder tempat menyimpan foto profil pegawai
├── db_sage_absensi.sql     # File database dump untuk instalasi awal
├── index.php               # Halaman Login
├── dashboard.php           # Dashboard utama untuk Staff
├── register.php            # Halaman registrasi Staff
└── profil.php              # Halaman profil Staff
```

## ⚙️ Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi ini di lingkungan lokal Anda (localhost):

1.  **Persiapan Lingkungan**: Pastikan Anda telah menginstal XAMPP, WAMP, atau *stack* serupa yang mendukung PHP 8+ dan MySQL/MariaDB.
2.  **Clone / Copy Repository**: Letakkan folder `sage_absensi` ke dalam direktori *web root* Anda (contoh: `c:\xampp\htdocs\sage_absensi`).
3.  **Setup Database**:
    *   Buka PHPMyAdmin (biasanya di `http://localhost/phpmyadmin`).
    *   Buat database baru dengan nama: `db_sage_absensi`.
    *   Import file `db_sage_absensi.sql` yang berada di root direktori project ke dalam database tersebut.
4.  **Konfigurasi Koneksi (Opsional)**:
    *   Buka file `api/db_connect.php`.
    *   Sesuaikan parameter koneksi seperti *username* dan *password* database jika berbeda dari default XAMPP (`root` tanpa password).
5.  **Konfigurasi Google Sign-In (Jika Diperlukan)**:
    *   Sistem ini menggunakan Google Client ID. Jika Anda ingin mengimplementasikannya di server *production*, pastikan Anda mengubah `data-client_id` di file `index.php` dan file terkait dengan Client ID dari Google Cloud Console milik Anda sendiri.
6.  **Jalankan Aplikasi**:
    *   Buka browser dan akses URL: `http://localhost/sage_absensi`

## 🔑 Akun Demo (Default)

Anda dapat menggunakan akun berikut untuk menguji sistem (berdasarkan data dummy dari database):

*   **Admin**:
    *   Email: `admin@perkumpulanelang.org`
    *   Password: *(Silakan cek hash password atau buat akun baru melalui database)*
*   **Staff**:
    *   Email: `staff@perkumpulanelang.org`
    *   Password: *(Silakan cek hash password atau buat akun baru melalui register.php)*

> **Catatan**: Jika Anda kesulitan login menggunakan akun default, disarankan untuk melakukan registrasi baru melalui halaman `register.php`, kemudian mengubah peran (role) akun tersebut menjadi `admin` langsung melalui tabel `staff` di PHPMyAdmin jika ingin mengakses fitur admin.

## 📌 Catatan Tambahan
*   Sistem menggunakan fungsi kalkulasi jarak untuk mendeteksi apakah lokasi user (diambil melalui Geolocation API browser) berada di dalam radius kantor. Pastikan Anda mengizinkan akses lokasi (*Allow Location*) pada browser saat mencoba melakukan absen.
