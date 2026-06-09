<?php
session_start();

// --- 1. KONEKSI DATABASE ---
$username = "system";
$password = "rakha9806"; 
$database = "//localhost:1522/FREE";
$conn = oci_connect($username, $password, $database);

if (!$conn) {
    $e = oci_error();
    die("Koneksi Gagal: " . $e['message']);
}

// --- 2. UPDATE STATUS PEMBAYARAN ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];

    // Update status di tabel bookings
    $query = "UPDATE bookings SET status = 'SUCCESS' WHERE booking_id = :bid";
    $stid = oci_parse($conn, $query);
    oci_bind_by_name($stid, ":bid", $booking_id);

    if (oci_execute($stid)) {
        oci_commit($conn);
        // Alihkan ke halaman sukses
        header("Location: sukses_pembayaran.php?id=" . $booking_id);
        exit();
    } else {
        $e = oci_error($stid);
        echo "Gagal memproses konfirmasi: " . $e['message'];
    }
    oci_free_statement($stid);
}
oci_close($conn);
?>