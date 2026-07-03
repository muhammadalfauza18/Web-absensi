// Tunggu sampai halaman selesai dimuat
document.addEventListener("DOMContentLoaded", function () {
  // Ambil elemen tombol dan status
  const tombolAbsen = document.getElementById("tombolAbsen");
  const statusAbsen = document.getElementById("statusAbsen");

  // Pastikan elemen tombol ada sebelum menambahkan event listener
  if (tombolAbsen) {
    // Ketika tombol diklik
    tombolAbsen.addEventListener("click", function () {
      statusAbsen.innerHTML =
        "<i class='fas fa-spinner fa-spin'></i> Sedang mengambil lokasi GPS Anda...";
      tombolAbsen.disabled = true; // Matikan tombol sementara

      // 1. MINTA LOKASI GPS (HTML5 Geolocation API)
      if (!navigator.geolocation) {
        statusAbsen.innerHTML = "Browser Anda tidak mendukung Geolocation.";
        tombolAbsen.disabled = false;
        return;
      }

      navigator.geolocation.getCurrentPosition(
        function (position) {
          // Jika SUKSES dapat lokasi
          const latitude = position.coords.latitude;
          const longitude = position.coords.longitude;

          statusAbsen.innerHTML = `Lokasi didapat. Mengirim ke server...`;

          // 2. KIRIM DATA LOKASI KE BACKEND
          let formData = new FormData();
          formData.append("latitude", latitude);
          formData.append("longitude", longitude);

          // Kirim menggunakan fetch API
          fetch("api/proses_absen.php", {
            method: "POST",
            body: formData,
          })
            .then((response) => response.json())
            .then((data) => {
              // 3. TAMPILKAN HASIL DARI SERVER
              if (data.status === "success") {
                statusAbsen.style.color = "green";
                statusAbsen.innerHTML = `<i class="fas fa-check-circle"></i> ${data.message}`;

                // REFRESH OTOMATIS
                setTimeout(function () {
                  location.reload();
                }, 1500);
              } else if (data.status === "error") {
                statusAbsen.style.color = "red";
                statusAbsen.innerHTML = `<i class="fas fa-times-circle"></i> ${data.message}`;
                tombolAbsen.disabled = false;
              } else {
                statusAbsen.style.color = "blue";
                statusAbsen.innerHTML = data.message;
                tombolAbsen.disabled = false;
              }
            })
            .catch((error) => {
              console.error("Fetch error:", error); // Tampilkan error detail di console
              statusAbsen.style.color = "red";
              statusAbsen.innerHTML = "Error: Tidak dapat terhubung ke server.";
              tombolAbsen.disabled = false;
            });
        },
        function (error) {
          // Jika GAGAL dapat lokasi
          let errorMessage = "Gagal mendapatkan lokasi: ";
          switch (error.code) {
            case error.PERMISSION_DENIED:
              errorMessage +=
                "Anda harus mengizinkan akses lokasi (Klik Allow).";
              break;
            case error.POSITION_UNAVAILABLE:
              errorMessage += "Informasi lokasi tidak tersedia.";
              break;
            case error.TIMEOUT:
              errorMessage += "Waktu permintaan lokasi habis.";
              break;
            default:
              errorMessage += "Terjadi kesalahan tidak dikenal.";
              break;
          }
          statusAbsen.style.color = "red";
          statusAbsen.innerHTML = errorMessage;
          tombolAbsen.disabled = false;
        }
      );
    });
  }
});
