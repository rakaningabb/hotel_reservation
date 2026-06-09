<?php
// Sesuaikan dengan data login Oracle kamu
$username = "system"; 
$password = "rakha9806";

// Format: //host:port/service_name
$database = "//localhost:1522/FREE";

// Melakukan koneksi ke database Oracle
$conn = oci_connect($username, $password, $database);

if (!$conn) {
    $e = oci_error();
    // Tetap tampilkan error jika gagal agar kamu tahu masalahnya
    die("Koneksi Gagal: " . htmlentities($e['message']));
} 

// Bagian "Koneksi Berhasil" sengaja dikosongkan (tanpa echo) 
// agar tidak mengganggu tampilan header/layout di halaman lain.

// Jangan tutup koneksi di sini karena file ini akan di-include oleh file lain
// oci_close($conn); 
?>