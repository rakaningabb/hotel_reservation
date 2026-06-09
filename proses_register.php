<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Disarankan gunakan password_hash($password, PASSWORD_DEFAULT)
    $role = $_POST['role'];

    // Query sesuai kolom di gambar: id, name, email, password, role
    $sql = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :pass, :role)";
    
    $parse = oci_parse($conn, $sql);

    // Binding data
    oci_bind_by_name($parse, ":name", $name);
    oci_bind_by_name($parse, ":email", $email);
    oci_bind_by_name($parse, ":pass", $password);
    oci_bind_by_name($parse, ":role", $role);

    $execute = oci_execute($parse);

    if ($execute) {
        echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
    } else {
        $e = oci_error($parse);
        echo "Gagal Daftar: " . $e['message'];
    }

    oci_free_statement($parse);
    oci_close($conn);
}
?>