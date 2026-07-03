<?php
// Fungsi untuk menghitung jarak antara dua koordinat GPS (Haversine Formula)
// Hasilnya dalam METER
function hitungJarak($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371000; // Jari-jari bumi dalam meter

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon / 2) * sin($dLon / 2);
    
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $jarak = $earthRadius * $c;

    return $jarak; // Mengembalikan jarak dalam meter
}
?>