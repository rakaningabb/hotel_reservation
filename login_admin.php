<?php
session_start();
// Koneksi ke Oracle
$conn = oci_connect("system", "rakha9806", "//localhost:1522/FREE");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query mencari user berdasarkan email dan password
    $query = "SELECT id, name, role FROM users WHERE email = :email AND password = :password";
    $stid = oci_parse($conn, $query);
    
    oci_bind_by_name($stid, ":email", $email);
    oci_bind_by_name($stid, ":password", $password);
    
    oci_execute($stid);
    $row = oci_fetch_array($stid, OCI_ASSOC);

    if ($row) {
        // Simpan data ke Session
        $_SESSION['user_id'] = $row['ID'];
        $_SESSION['admin_name'] = $row['NAME'];
        $_SESSION['role'] = $row['ROLE'];

        // CEK APAKAH DIA ADMIN
        if ($row['ROLE'] == 'admin') {
            // Jika admin, arahkan ke dashboard admin
            header("Location: admin/dashboard.php");
        } else {
            // Jika user biasa, arahkan ke halaman utama
            header("Location: index.php");
        }
    } else {
        echo "<script>alert('Login Gagal! Akun tidak ditemukan.');</script>";
    }
}
?>