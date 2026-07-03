<?php
// Kita akan membuat hash asli untuk kata "admin123"
$password_asli = "admin123";
$hash_baru = password_hash($password_asli, PASSWORD_DEFAULT);

echo "<h3>Copy kode aneh di bawah ini:</h3>";
echo "<b>" . $hash_baru . "</b>";
?>