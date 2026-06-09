<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Gunakan query yang aman dari SQL Injection
    $sql = "SELECT * FROM users WHERE email = :email AND password = :pass";
    $parse = oci_parse($conn, $sql);

    oci_bind_by_name($parse, ":email", $email);
    oci_bind_by_name($parse, ":pass", $password);

    oci_execute($parse);

    $row = oci_fetch_array($parse, OCI_ASSOC);

    if ($row) {
        // Simpan data user ke session
        $_SESSION['user_id'] = $row['ID'];
        $_SESSION['admin_name'] = $row['NAME']; // Ini yang akan dipanggil di index.php
        $_SESSION['role'] = $row['ROLE'];

        if (strtolower($row['ROLE']) == 'admin') {
            echo "<script>alert('Selamat Datang Admin, " . $row['NAME'] . "!'); window.location='admin/dashboard.php';</script>";
        } else {
            echo "<script>alert('Selamat Datang, " . $row['NAME'] . "!'); window.location='index.php';</script>";
        }
        
    } else {
        echo "<script>alert('Email atau Password salah!'); window.location='login.php';</script>";
    }

    oci_free_statement($parse);
    oci_close($conn);
}
?>